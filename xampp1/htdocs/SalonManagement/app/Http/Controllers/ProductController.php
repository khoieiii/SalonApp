<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(\App\Http\Middleware\EnsureStaffRole::class.':admin,general');
    }

    public function index(Request $request)
    {
        $query = Product::with('primaryImage');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('brand', 'like', "%{$term}%"));
        }
        if ($request->filled('stock')) {
            $query->where('stock_quantity', '<=', DB::raw('min_stock'));
        }

        $products = $query->orderBy('name')->paginate(20)->withQueryString();
        $stats = [
            'total'     => Product::count(),
            'lowStock'  => Product::whereColumn('stock_quantity', '<=', 'min_stock')->count(),
            'outOfStock'=> Product::where('stock_quantity', 0)->count(),
            'totalValue'=> Product::sum(DB::raw('price * stock_quantity')),
        ];

        return view('dashboard.products.index', compact('products', 'stats'));
    }

    public function create()
    {
        return view('dashboard.products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string|max:2000',
            'category'          => 'required|in:hair,nail,skincare,accessory,other',
            'brand'             => 'nullable|string|max:255',
            'price'             => 'required|numeric|min:0',
            'stock_quantity'    => 'required|integer|min:0',
            'min_stock'         => 'nullable|integer|min:0',
            'unit'              => 'nullable|string|max:50',
            'is_active'         => 'nullable|string',
        ]);

        $product = Product::create(array_merge($data, [
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]));

        return redirect()
            ->route('products.index')
            ->with('success', 'Đã thêm sản phẩm "' . $product->name . '".');
    }

    public function show(Product $product)
    {
        $product->load('images');
        return view('dashboard.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $product->load('images');
        return view('dashboard.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string|max:2000',
            'category'          => 'required|in:hair,nail,skincare,accessory,other',
            'brand'             => 'nullable|string|max:255',
            'price'             => 'required|numeric|min:0',
            'stock_quantity'    => 'required|integer|min:0',
            'min_stock'         => 'nullable|integer|min:0',
            'unit'              => 'nullable|string|max:50',
            'is_active'         => 'nullable|string',
        ]);

        // Checkbox HTML không gửi giá trị khi unchecked → dùng has() để phân biệt
        $product->update(array_merge($data, [
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]));

        // Ảnh được quản lý hoàn toàn bằng AJAX — KHÔNG xóa khi submit form
        // Các thao tác upload/xóa/đặt-chính gọi riêng qua endpoints khác
        return redirect()
            ->route('products.index')
            ->with('success', 'Đã cập nhật sản phẩm "' . $product->name . '".');
    }

    public function destroy(Request $request, Product $product)
    {
        try {
            // Delete image files
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->image_path);
            }

            $name = $product->name;
            $product->delete();

            if ($request->wantsJson()) {
                return response()->json(['success' => true, 'message' => "Đã xóa sản phẩm \"{$name}\"."]);
            }

            return redirect()
                ->route('products.index')
                ->with('success', "Đã xóa sản phẩm \"{$name}\".");
        } catch (Throwable $e) {
            Log::error('Product delete failed: ' . $e->getMessage());
            return back()->withErrors(['Xóa sản phẩm thất bại.']);
        }
    }

    // ── Image management ─────────────────────────────────────────────

    public function uploadImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        try {
            $path = $request->file('image')->store('products', 'public');

            $isFirst = $product->images()->count() === 0;

            $image = $product->images()->create([
                'image_path'   => $path,
                'alt_text'     => $product->name,
                'is_primary'   => $isFirst,
                'sort_order'   => $product->images()->max('sort_order') + 1,
            ]);

            return response()->json([
                'success' => true,
                'image'    => [
                    'id'         => $image->id,
                    'url'        => asset('storage/' . $path),
                    'is_primary' => $image->is_primary,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error('Product image upload failed: ' . $e->getMessage());
            return response()->json(['message' => 'Upload thất bại.'], 422);
        }
    }

    public function deleteImage(Request $request, Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(403);
        }

        try {
            Storage::disk('public')->delete($image->image_path);
            $wasPrimary = $image->is_primary;
            $image->delete();

            // If deleted image was primary, set another one as primary
            if ($wasPrimary && $product->images()->exists()) {
                $first = $product->images()->orderBy('sort_order')->first();
                $first->update(['is_primary' => true]);
            }

            return response()->json(['success' => true]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Xóa ảnh thất bại.'], 422);
        }
    }

    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(403);
        }

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return response()->json(['success' => true]);
    }

    // ── Stock management ──────────────────────────────────────────────

    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate([
            'stock_quantity' => 'required|integer|min:0',
            'note'           => 'nullable|string|max:500',
        ]);

        $old = $product->stock_quantity;
        $product->update(['stock_quantity' => $data['stock_quantity']]);

        Log::info('Stock adjusted', [
            'product_id' => $product->id,
            'product'    => $product->name,
            'old'        => $old,
            'new'        => $data['stock_quantity'],
            'note'       => $data['note'] ?? null,
            'by'         => auth('staff')->id(),
        ]);

        $message = "Đã cập nhật tồn kho: {$old} → {$data['stock_quantity']}";
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

}

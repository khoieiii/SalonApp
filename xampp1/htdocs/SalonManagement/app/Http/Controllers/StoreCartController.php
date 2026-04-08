<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StoreCartController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();
        CartItem::where('customer_id', $customer->id)->whereDoesntHave('product')->delete();

        $items = CartItem::with(['product.primaryImage'])
            ->where('customer_id', $customer->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        $subtotal = 0;
        foreach ($items as $row) {
            if ($row->product) {
                $subtotal += (float) $row->product->price * (int) $row->quantity;
            }
        }

        return view('store.cart.index', compact('items', 'subtotal'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1|max:999',
        ]);

        $json = $request->expectsJson() || $request->wantsJson();

        $qty = (int) ($data['quantity'] ?? 1);
        $product = Product::where('id', $data['product_id'])->where('is_active', true)->first();

        if (!$product) {
            return $json
                ? response()->json(['success' => false, 'message' => 'Sản phẩm không tồn tại.'], 422)
                : back()->with('error', 'Sản phẩm không tồn tại.');
        }

        if ($product->stock_quantity < 1) {
            return $json
                ? response()->json(['success' => false, 'message' => 'Sản phẩm đã hết hàng.'], 422)
                : back()->with('error', 'Sản phẩm đã hết hàng.');
        }

        $customerId = Auth::guard('customer')->id();

        $item = CartItem::firstOrNew([
            'customer_id' => $customerId,
            'product_id'  => $product->id,
        ]);

        $newQty = (int) $item->quantity + $qty;
        if ($newQty > $product->stock_quantity) {
            $msg = 'Số lượng vượt quá tồn kho (còn ' . $product->stock_quantity . ').';

            return $json
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : back()->with('error', $msg);
        }

        $item->quantity = $newQty;
        $item->save();

        if ($json) {
            return response()->json(['success' => true, 'message' => 'Đã thêm vào giỏ hàng.']);
        }

        return back()->with('success', 'Đã thêm "' . $product->name . '" vào giỏ hàng.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $product = $cartItem->product;
        if (!$product || !$product->is_active) {
            $cartItem->delete();
            return back()->with('error', 'Sản phẩm không còn bán.');
        }

        if ($data['quantity'] > $product->stock_quantity) {
            return back()->with('error', 'Chỉ còn tối đa ' . $product->stock_quantity . ' sản phẩm trong kho.');
        }

        $cartItem->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Đã cập nhật số lượng.');
    }

    public function remove(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);
        $cartItem->delete();

        return back()->with('success', 'Đã xóa khỏi giỏ hàng.');
    }

    public function checkout()
    {
        $customer = Auth::guard('customer')->user();

        $items = CartItem::with('product')
            ->where('customer_id', $customer->id)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('customer.cart')->with('error', 'Giỏ hàng trống.');
        }

        foreach ($items as $row) {
            if (!$row->product || !$row->product->is_active) {
                return redirect()->route('customer.cart')->with('error', 'Có sản phẩm không còn bán. Vui lòng cập nhật giỏ hàng.');
            }
            if ($row->quantity > $row->product->stock_quantity) {
                return redirect()->route('customer.cart')->with('error', 'Số lượng "' . $row->product->name . '" vượt tồn kho.');
            }
        }

        $order = DB::transaction(function () use ($items, $customer) {
            $total = 0;
            foreach ($items as $row) {
                $total += (float) $row->product->price * (int) $row->quantity;
            }

            $order = ProductOrder::create([
                'customer_id'     => $customer->id,
                'amount'          => $total,
                'paid_amount'     => 0,
                'payment_status'  => 'unpaid',
                'status'          => 'pending_payment',
            ]);

            foreach ($items as $row) {
                ProductOrderItem::create([
                    'product_order_id' => $order->id,
                    'product_id'       => $row->product_id,
                    'quantity'         => $row->quantity,
                    'unit_price'       => $row->product->price,
                    'product_name'     => $row->product->name,
                ]);
            }

            CartItem::where('customer_id', $customer->id)->delete();

            return $order;
        });

        return redirect()
            ->route('product-orders.pay', $order)
            ->with('success', 'Vui lòng hoàn tất thanh toán đơn hàng #' . $order->id);
    }

    private function authorizeCartItem(CartItem $cartItem): void
    {
        if ((int) $cartItem->customer_id !== (int) Auth::guard('customer')->id()) {
            abort(403);
        }
    }
}

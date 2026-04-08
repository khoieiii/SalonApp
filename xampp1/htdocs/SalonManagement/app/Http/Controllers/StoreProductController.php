<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('primaryImage')
            ->where('is_active', true);

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('name')->get();

        $categories = [
            'hair'     => 'Tóc',
            'nail'     => 'Nail',
            'skincare' => 'Chăm sóc da',
            'accessory'=> 'Phụ kiện',
        ];

        return view('store.products.index', compact('products', 'categories'));
    }
}

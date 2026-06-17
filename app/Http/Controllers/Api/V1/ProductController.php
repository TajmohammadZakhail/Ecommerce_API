<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Product::all()
        ]);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->first();
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $product]);
    }

    public function byCategory($categorySlug)
    {
        // ساده برای تست
        return response()->json(['success' => true, 'data' => []]);
    }

    public function search(Request $request)
    {
        return response()->json(['success' => true, 'data' => []]);
    }

    public function bestSellers()
    {
        return response()->json(['success' => true, 'data' => []]);
    }
}
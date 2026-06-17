<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        try {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            $cart->load('items.product');
            
            return response()->json([
                'success' => true,
                'data' => $cart
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function add(Request $request)
    {
        try {
            // ساده‌ترین روش: دریافت از request
            $productId = $request->input('product_id');
            $quantity = $request->input('quantity', 1);
            
            if (!$productId) {
                return response()->json([
                    'success' => false,
                    'message' => 'product_id الزامی است'
                ], 400);
            }

            $product = Product::find($productId);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'محصول یافت نشد'
                ], 404);
            }

            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'محصول به سبد خرید اضافه شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function remove($id)
    {
        try {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'سبد خرید خالی است'], 404);
            }
            
            $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $id)->first();
            if (!$cartItem) {
                return response()->json(['success' => false, 'message' => 'آیتم یافت نشد'], 404);
            }
            
            $cartItem->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'آیتم از سبد خرید حذف شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function clear()
    {
        try {
            $cart = Cart::where('user_id', Auth::id())->first();
            if ($cart) {
                $cart->items()->delete();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'سبد خرید خالی شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function total()
    {
        try {
            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) {
                return response()->json(['success' => true, 'data' => ['total' => 0, 'items_count' => 0]]);
            }
            
            $total = $cart->items->sum(function($item) {
                return $item->price * $item->quantity;
            });
            $count = $cart->items->sum('quantity');
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'items_count' => $count
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $quantity = $request->input('quantity', 1);

            $cart = Cart::where('user_id', Auth::id())->first();
            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'سبد خرید خالی است'], 404);
            }
            
            $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $id)->first();
            if (!$cartItem) {
                return response()->json(['success' => false, 'message' => 'آیتم یافت نشد'], 404);
            }
            
            $cartItem->update(['quantity' => $quantity]);
            
            return response()->json([
                'success' => true,
                'message' => 'تعداد بروزرسانی شد'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartService
{
    // دریافت یا ایجاد سبد خرید
    public function getCart(int $userId): Cart
    {
        return Cart::with('items.product')
            ->where('user_id', $userId)
            ->firstOrCreate(['user_id' => $userId]);
    }

    // افزودن محصول به سبد خرید
    public function addItem(int $userId, int $productId, int $quantity = 1): CartItem
    {
        return DB::transaction(function () use ($userId, $productId, $quantity) {
            $product = Product::available()->findOrFail($productId);
            
            $cart = $this->getCart($userId);
            
            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                $cartItem = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);
            }

            Log::info('Product added to cart', [
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity
            ]);

            return $cartItem->fresh();
        });
    }

    // حذف یک آیتم از سبد خرید
    public function removeItem(int $userId, int $cartItemId): Cart
    {
        $cart = $this->getCart($userId);
        
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->firstOrFail();
        
        $cartItem->delete();

        Log::info('Product removed from cart', [
            'user_id' => $userId,
            'cart_item_id' => $cartItemId
        ]);

        return $cart->fresh();
    }

    // بروزرسانی تعداد یک آیتم
    public function updateQuantity(int $userId, int $cartItemId, int $quantity): CartItem
    {
        $cart = $this->getCart($userId);
        
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('id', $cartItemId)
            ->firstOrFail();

        if ($quantity <= 0) {
            $cartItem->delete();
            throw new \Exception('تعداد باید بیشتر از صفر باشد');
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem->fresh();
    }

    // خالی کردن سبد خرید
    public function clearCart(int $userId): Cart
    {
        $cart = $this->getCart($userId);
        $cart->items()->delete();

        Log::info('Cart cleared', ['user_id' => $userId]);

        return $cart->fresh();
    }

    // محاسبه مجموع قیمت
    public function getTotal(int $userId): float
    {
        $cart = $this->getCart($userId);
        return $cart->items->sum(function($item) {
            return $item->price * $item->quantity;
        });
    }

    // تعداد کل آیتم‌ها
    public function getItemCount(int $userId): int
    {
        $cart = $this->getCart($userId);
        return $cart->items->sum('quantity');
    }

    // گرفتن آیتم‌های سبد خرید
    public function getItems(int $userId)
    {
        $cart = $this->getCart($userId);
        return $cart->items;
    }
}
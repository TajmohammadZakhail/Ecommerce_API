<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    private CartService $cartService;
    private ProductService $productService;

    public function __construct()
    {
        $this->cartService = new CartService();
        $this->productService = new ProductService();
    }

    // ایجاد سفارش جدید از سبد خرید
    public function createOrderFromCart(int $userId, array $shippingAddress): Order
    {
        return DB::transaction(function () use ($userId, $shippingAddress) {
            $cart = $this->cartService->getCart($userId);
            
            if ($cart->items->isEmpty()) {
                throw new \Exception('سبد خرید خالی است');
            }

            $totalAmount = $this->cartService->getTotal($userId);

            $order = Order::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'shipping_address' => json_encode($shippingAddress),
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            // انتقال آیتم‌ها از سبد خرید به سفارش
            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                ]);

                // کاهش موجودی محصول
                $product = Product::find($cartItem->product_id);
                if ($product) {
                    $this->productService->decreaseStock($product, $cartItem->quantity);
                }
            }

            // خالی کردن سبد خرید
            $this->cartService->clearCart($userId);

            Log::info('Order created from cart', [
                'user_id' => $userId,
                'order_id' => $order->id,
                'total_amount' => $totalAmount
            ]);

            return $order->load('items.product');
        });
    }

    // دریافت سفارشات کاربر
    public function getUserOrders(int $userId)
    {
        return Order::with('items.product')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // دریافت یک سفارش با جزئیات
    public function getOrder(int $userId, int $orderId): Order
    {
        return Order::with('items.product')
            ->where('user_id', $userId)
            ->where('id', $orderId)
            ->firstOrFail();
    }

    // بروزرسانی وضعیت سفارش (ادمین)
    public function updateOrderStatus(int $orderId, string $status): Order
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);

        Log::info('Order status updated', [
            'order_id' => $orderId,
            'status' => $status
        ]);

        return $order->fresh();
    }

    // لغو سفارش
    public function cancelOrder(int $userId, int $orderId): Order
    {
        $order = Order::where('user_id', $userId)
            ->where('id', $orderId)
            ->firstOrFail();

        if (!in_array($order->status, ['pending', 'processing'])) {
            throw new \Exception('سفارش قابل لغو نیست');
        }

        // برگرداندن موجودی
        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $this->productService->increaseStock($product, $item->quantity);
            }
        }

        $order->update(['status' => 'cancelled']);

        Log::info('Order cancelled', [
            'user_id' => $userId,
            'order_id' => $orderId
        ]);

        return $order->fresh();
    }

    // آمار فروش (ادمین)
    public function getSalesStats()
    {
        return [
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'today_orders' => Order::whereDate('created_at', today())->count(),
        ];
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // پردازش پرداخت
    public function process(Request $request): JsonResponse
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_method' => ['required', 'in:credit_card,bank_transfer,wallet'],
        ]);

        $order = Order::where('user_id', auth()->id())
            ->where('id', $request->order_id)
            ->where('payment_status', 'pending')
            ->firstOrFail();

        // شبیه‌سازی پرداخت
        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TXN-' . time() . '-' . uniqid(),
            'amount' => $order->total_amount,
            'payment_method' => $request->payment_method,
            'status' => 'completed',
        ]);

        // بروزرسانی وضعیت پرداخت سفارش
        $order->update(['payment_status' => 'paid']);

        return response()->json([
            'success' => true,
            'message' => 'پرداخت با موفقیت انجام شد',
            'data' => [
                'transaction_id' => $payment->transaction_id,
                'amount' => $payment->amount,
                'status' => $payment->status,
            ],
        ]);
    }

    // وضعیت پرداخت
    public function status(int $orderId): JsonResponse
    {
        $order = Order::where('user_id', auth()->id())
            ->where('id', $orderId)
            ->firstOrFail();

        $payment = Payment::where('order_id', $order->id)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'payment_status' => $order->payment_status,
                'transaction_id' => $payment?->transaction_id,
                'amount' => $payment?->amount,
            ],
        ]);
    }
}
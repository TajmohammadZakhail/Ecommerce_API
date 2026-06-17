<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService) {}

    // لیست سفارشات کاربر
    public function index(): JsonResponse
    {
        $orders = $this->orderService->getUserOrders(auth()->id());

        return response()->json([
            'success' => true,
            'data' => OrderResource::collection($orders),
        ]);
    }

    // نمایش یک سفارش
    public function show(int $orderId): JsonResponse
    {
        $order = $this->orderService->getOrder(auth()->id(), $orderId);

        return response()->json([
            'success' => true,
            'data' => new OrderResource($order),
        ]);
    }

    // تسویه حساب و ایجاد سفارش
    public function checkout(CheckoutRequest $request): JsonResponse
    {
        try {
            // تبدیل shipping_address به آرایه
            $shippingAddress = [
                'address' => $request->shipping_address,
                'city' => $request->city ?? null,
                'province' => $request->province ?? null,
                'postal_code' => $request->postal_code ?? null,
            ];

            $order = $this->orderService->createOrderFromCart(
                auth()->id(),
                $shippingAddress
            );

            return response()->json([
                'success' => true,
                'message' => 'سفارش با موفقیت ثبت شد',
                'data' => new OrderResource($order),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // لغو سفارش
    public function cancel(int $orderId): JsonResponse
    {
        try {
            $order = $this->orderService->cancelOrder(auth()->id(), $orderId);

            return response()->json([
                'success' => true,
                'message' => 'سفارش با موفقیت لغو شد',
                'data' => new OrderResource($order),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    // ========== مدیریت سفارشات (ادمین) ==========

    // لیست همه سفارشات (ادمین)
    public function adminIndex(Request $request): JsonResponse
    {
        $query = \App\Models\Order::with('user', 'items.product');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => OrderResource::collection($orders),
        ]);
    }

    // بروزرسانی وضعیت سفارش (ادمین)
    public function updateStatus(Request $request, int $orderId): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,completed,cancelled'],
        ]);

        $order = $this->orderService->updateOrderStatus($orderId, $request->status);

        return response()->json([
            'success' => true,
            'message' => 'وضعیت سفارش بروزرسانی شد',
            'data' => new OrderResource($order),
        ]);
    }

    // آمار فروش (ادمین)
    public function stats(): JsonResponse
    {
        $stats = $this->orderService->getSalesStats();

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
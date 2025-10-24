<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {
        $this->middleware('auth');
        $this->middleware('can:viewAny,App\Models\Order');
    }

    /**
     * Display a listing of orders for the provider
     */
    public function index(Request $request): JsonResponse
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return response()->json(['error' => 'Provider not found'], 404);
        }

        $orders = Order::where('provider_id', $provider->id)
            ->with(['items.product'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'orders' => $orders,
            'summary' => $this->orderService->getOrderSummary($provider->id),
        ]);
    }

    /**
     * Store a newly created order
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return response()->json(['error' => 'Provider not found'], 404);
        }

        try {
            $order = $this->orderService->createWholesaleOrder(
                $request->validated(),
                $provider->id
            );

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create order',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified order
     */
    public function show(Order $order): JsonResponse
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'provider']);

        return response()->json(['order' => $order]);
    }

    /**
     * Cancel the specified order
     */
    public function cancel(Order $order): JsonResponse
    {
        $this->authorize('cancel', $order);

        if ($order->status !== 'pending') {
            return response()->json([
                'error' => 'Only pending orders can be cancelled',
            ], 400);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json([
            'message' => 'Order cancelled successfully',
            'order' => $order,
        ]);
    }

    /**
     * Get available products for ordering
     */
    public function products(): JsonResponse
    {
        $products = Product::where('status', 'active')
            ->select(['id', 'name', 'description', 'sku', 'wholesale_price', 'retail_price'])
            ->orderBy('name')
            ->get();

        return response()->json(['products' => $products]);
    }
}

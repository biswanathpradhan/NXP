<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private OrderService $orderService
    ) {
        //
    }

    /**
     * Display a listing of orders for the provider
     */
    public function index(Request $request)
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your provider profile.');
        }

        $orders = Order::where('provider_id', $provider->id)
            ->with(['items.product'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('provider.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order
     */
    public function create()
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your provider profile.');
        }

        $products = Product::where('status', 'active')
            ->where('track_stock', true)
            ->where('stock_quantity', '>', 0)
            ->select(['id', 'name', 'description', 'sku', 'wholesale_price', 'category', 'stock_quantity'])
            ->orderBy('name')
            ->get();

        return view('provider.orders.create', compact('products', 'provider'));
    }

    /**
     * Store a newly created order
     */
    public function store(StoreOrderRequest $request)
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your provider profile.');
        }

        try {
            // Debug: Log request data
            \Log::info('Order creation request data:', $request->validated());
            
            $order = $this->orderService->createWholesaleOrder(
                $request->validated(),
                $provider->id
            );

            \Log::info('Order created successfully:', ['order_id' => $order->id, 'order_number' => $order->order_number]);

            return redirect()->route('provider.orders.show', $order)
                ->with('success', 'Order created successfully! Order Number: ' . $order->order_number);
        } catch (\Exception $e) {
            \Log::error('Order creation failed:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create order: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified order
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'provider']);

        return view('provider.orders.show', compact('order'));
    }

    /**
     * Cancel the specified order
     */
    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending orders can be cancelled');
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Order cancelled successfully');
    }

    /**
     * Cancel multiple orders
     */
    public function bulkCancel(Request $request)
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('profile.edit')->with('error', 'Please complete your provider profile.');
        }

        $orderIds = explode(',', $request->input('order_ids'));
        
        if (empty($orderIds) || $orderIds[0] === '') {
            return redirect()->back()->with('error', 'No orders selected for cancellation.');
        }

        $orders = Order::where('provider_id', $provider->id)
            ->whereIn('id', $orderIds)
            ->where('status', 'pending')
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'No pending orders found to cancel.');
        }

        $cancelledCount = 0;
        $errors = [];

        foreach ($orders as $order) {
            try {
                $this->authorize('cancel', $order);
                $order->update(['status' => 'cancelled']);
                $cancelledCount++;
            } catch (\Exception $e) {
                $errors[] = "Order #{$order->order_number}: {$e->getMessage()}";
            }
        }

        if ($cancelledCount > 0) {
            $message = "Successfully cancelled {$cancelledCount} order(s).";
            if (!empty($errors)) {
                $message .= " Some orders could not be cancelled: " . implode(', ', $errors);
            }
            return redirect()->back()->with('success', $message);
        } else {
            return redirect()->back()->with('error', 'No orders could be cancelled. ' . implode(', ', $errors));
        }
    }

}

<?php

namespace App\Services;

use App\Events\OrderCreated;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Create a new wholesale order
     */
    public function createWholesaleOrder(array $data, int $providerId): Order
    {
        return DB::transaction(function () use ($data, $providerId) {
            // Generate order number
            $orderNumber = $this->generateOrderNumber();
            
            // Calculate total amount
            $totalAmount = $this->calculateTotalAmount($data['items']);
            
            // Create the order
            $order = Order::create([
                'provider_id' => $providerId,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'],
                'notes' => $data['notes'] ?? null,
                'ordered_at' => now(),
            ]);

            // Create order items
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->wholesale_price,
                    'total_price' => $product->wholesale_price * $item['quantity'],
                ]);
            }

            // Fire order created event
            event(new OrderCreated($order));

            return $order->load('items.product');
        });
    }

    /**
     * Generate unique order number
     */
    private function generateOrderNumber(): string
    {
        $prefix = 'WH';
        $timestamp = now()->format('Ymd');
        $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        return $prefix . $timestamp . $random;
    }

    /**
     * Calculate total amount for order items
     */
    private function calculateTotalAmount(array $items): float
    {
        $total = 0;
        
        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $total += $product->wholesale_price * $item['quantity'];
        }
        
        return $total;
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);
        
        if ($status === 'shipped') {
            $order->update(['shipped_at' => now()]);
        } elseif ($status === 'completed') {
            $order->update(['delivered_at' => now()]);
        }
        
        return $order;
    }

    /**
     * Get order summary for provider
     */
    public function getOrderSummary(int $providerId): array
    {
        $orders = Order::where('provider_id', $providerId)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'total_orders' => $orders->count(),
            'pending_orders' => $orders->where('status', 'pending')->count(),
            'completed_orders' => $orders->where('status', 'completed')->count(),
            'total_spent' => $orders->sum('total_amount'),
            'recent_orders' => $orders->take(5),
        ];
    }
}

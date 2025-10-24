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
            
            // Calculate amounts
            $subtotalAmount = $this->calculateSubtotalAmount($data['items']);
            $taxRate = 0.085; // 8.5% tax rate
            $taxAmount = $subtotalAmount * $taxRate;
            $totalAmount = $subtotalAmount + $taxAmount;
            
            // Create the order
            $order = Order::create([
                'provider_id' => $providerId,
                'order_number' => $orderNumber,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'subtotal_amount' => $subtotalAmount,
                'tax_amount' => $taxAmount,
                'tax_rate' => $taxRate,
                'shipping_address' => $data['shipping_address'] ?? $this->buildAddressString($data, 'shipping'),
                'billing_address' => $data['billing_address'] ?? $this->buildAddressString($data, 'billing'),
                'shipping_street' => $data['shipping_street'] ?? null,
                'shipping_city' => $data['shipping_city'] ?? null,
                'shipping_state' => $data['shipping_state'] ?? null,
                'shipping_zip' => $data['shipping_zip'] ?? null,
                'shipping_country' => $data['shipping_country'] ?? null,
                'billing_street' => $data['billing_street'] ?? null,
                'billing_city' => $data['billing_city'] ?? null,
                'billing_state' => $data['billing_state'] ?? null,
                'billing_zip' => $data['billing_zip'] ?? null,
                'billing_country' => $data['billing_country'] ?? null,
                'notes' => $data['notes'] ?? null,
                'ordered_at' => now(),
            ]);

            // Create order items and update inventory
            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Check if product has sufficient stock
                if ($product->track_stock && $product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}, Requested: {$item['quantity']}");
                }
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->wholesale_price,
                    'total_price' => $product->wholesale_price * $item['quantity'],
                ]);
                
                // Update product stock if tracking is enabled
                if ($product->track_stock) {
                    $product->adjustStock(-$item['quantity'], 'Order #' . $orderNumber);
                }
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
     * Calculate subtotal amount for order items
     */
    private function calculateSubtotalAmount(array $items): float
    {
        $subtotal = 0;
        
        foreach ($items as $item) {
            $product = Product::findOrFail($item['product_id']);
            $subtotal += $product->wholesale_price * $item['quantity'];
        }
        
        return $subtotal;
    }

    /**
     * Calculate total amount for order items (including tax)
     */
    private function calculateTotalAmount(array $items): float
    {
        $subtotal = $this->calculateSubtotalAmount($items);
        $taxRate = 0.085; // 8.5% tax rate
        $tax = $subtotal * $taxRate;
        
        return $subtotal + $tax;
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

    /**
     * Build address string from address components
     */
    private function buildAddressString(array $data, string $type): string
    {
        $street = $data[$type . '_street'] ?? '';
        $city = $data[$type . '_city'] ?? '';
        $state = $data[$type . '_state'] ?? '';
        $zip = $data[$type . '_zip'] ?? '';
        $country = $data[$type . '_country'] ?? '';
        
        return trim($street . ', ' . $city . ', ' . $state . ' ' . $zip . ', ' . $country, ', ');
    }
}

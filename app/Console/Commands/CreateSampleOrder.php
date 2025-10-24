<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\Provider;
use App\Services\OrderService;
use Illuminate\Console\Command;

class CreateSampleOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:create-sample {provider_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a sample wholesale order for a provider';

    /**
     * Execute the console command.
     */
    public function handle(OrderService $orderService)
    {
        $providerId = $this->argument('provider_id');
        
        $provider = Provider::find($providerId);
        if (!$provider) {
            $this->error("Provider with ID {$providerId} not found.");
            return 1;
        }

        $products = Product::where('status', 'active')->take(3)->get();
        if ($products->isEmpty()) {
            $this->error('No active products found. Please run the seeders first.');
            return 1;
        }

        $orderData = [
            'items' => $products->map(function ($product) {
                return [
                    'product_id' => $product->id,
                    'quantity' => rand(1, 5),
                ];
            })->toArray(),
            'shipping_address' => $provider->address . ', ' . $provider->city . ', ' . $provider->state . ' ' . $provider->zip_code,
            'billing_address' => $provider->address . ', ' . $provider->city . ', ' . $provider->state . ' ' . $provider->zip_code,
            'notes' => 'Sample order created via artisan command',
        ];

        try {
            $order = $orderService->createWholesaleOrder($orderData, $providerId);
            
            $this->info("Order created successfully!");
            $this->line("Order Number: {$order->order_number}");
            $this->line("Total Amount: $" . number_format($order->total_amount, 2));
            $this->line("Status: {$order->status}");
            $this->line("Items: " . $order->items->count());
            
            return 0;
        } catch (\Exception $e) {
            $this->error("Failed to create order: " . $e->getMessage());
            return 1;
        }
    }
}

<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Order $order
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // In a real application, you would send an actual email here
            // For this demo, we'll just log the order confirmation
            
            Log::info('Order confirmation email sent', [
                'order_id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'provider_id' => $this->order->provider_id,
                'total_amount' => $this->order->total_amount,
            ]);

            // Example of what the email would contain:
            $emailData = [
                'order' => $this->order,
                'provider' => $this->order->provider,
                'items' => $this->order->items,
            ];

            // In production, you would use:
            // Mail::to($this->order->provider->email)->send(new OrderConfirmationMail($emailData));
            
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
            ]);
            
            // Re-throw the exception to mark the job as failed
            throw $e;
        }
    }
}

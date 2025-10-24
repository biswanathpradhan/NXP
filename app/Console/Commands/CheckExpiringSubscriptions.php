<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\Patient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class CheckExpiringSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check-expiring';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for subscriptions expiring in the next 10 days and send renewal notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expiring subscriptions...');

        // Get subscriptions expiring in the next 10 days
        $expiringSubscriptions = Subscription::where('status', 'active')
            ->where('end_date', '<=', now()->addDays(10))
            ->where('end_date', '>=', now())
            ->with(['patient.user', 'product'])
            ->get();

        if ($expiringSubscriptions->isEmpty()) {
            $this->info('No expiring subscriptions found.');
            return;
        }

        $this->info("Found {$expiringSubscriptions->count()} expiring subscriptions.");

        // Group by patient
        $patientsWithExpiringSubscriptions = $expiringSubscriptions->groupBy('patient_id');

        foreach ($patientsWithExpiringSubscriptions as $patientId => $subscriptions) {
            $patient = $subscriptions->first()->patient;
            
            $this->info("Processing patient: {$patient->name}");

            // Send renewal notification
            try {
                $invoiceData = [
                    'patient' => $patient,
                    'subscriptions' => $subscriptions,
                    'total_amount' => $subscriptions->sum('total_amount'),
                    'invoice_number' => 'AUTO-REN-' . time() . '-' . $patient->id,
                    'due_date' => now()->addDays(30)
                ];

                // Send email notification
                Mail::send('emails.renewal-invoice', $invoiceData, function ($message) use ($patient) {
                    $message->to($patient->email, $patient->name)
                        ->subject('Subscription Renewal Invoice - HSL LABS');
                });

                // Create notification for patient dashboard
                $patient->user->notifications()->create([
                    'type' => 'subscription_renewal',
                    'data' => [
                        'message' => 'Your subscription renewal invoice has been automatically sent to your email.',
                        'invoice_number' => $invoiceData['invoice_number'],
                        'total_amount' => $invoiceData['total_amount']
                    ],
                    'read_at' => null
                ]);

                $this->info("✓ Renewal notification sent to {$patient->name}");
            } catch (\Exception $e) {
                $this->error("✗ Failed to send notification to {$patient->name}: " . $e->getMessage());
            }
        }

        $this->info('Expiring subscriptions check completed.');
    }
}

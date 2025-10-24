<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Subscription;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::with(['subscriptions.product', 'payments'])
            ->withCount('subscriptions')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.patients.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        $patient->load(['subscriptions.product', 'payments']);
        
        return view('admin.patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('admin.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:patients,email,' . $patient->id,
                    'phone' => 'required|string|max:20',
                    'date_of_birth' => 'nullable|date',
                    'surgery_date' => 'nullable|date',
                    'address' => 'nullable|string|max:500',
                    'city' => 'nullable|string|max:100',
                    'state' => 'nullable|string|max:100',
                    'zip_code' => 'nullable|string|max:20',
                    'emergency_contact_name' => 'nullable|string|max:255',
                    'emergency_contact_phone' => 'nullable|string|max:20',
                    'status' => 'required|in:active,inactive',
                    'subscription_expiry_date' => 'nullable|date|after_or_equal:today',
                ]);

        $patient->update($request->all());

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient updated successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient deleted successfully!');
    }

    public function getRenewalData(Patient $patient)
    {
        $expiringSubscriptions = $patient->subscriptions()
            ->where('status', 'active')
            ->where('end_date', '<=', now()->addDays(10))
            ->where('end_date', '>=', now())
            ->with('product')
            ->get();

        return response()->json([
            'patient' => $patient,
            'expiringSubscriptions' => $expiringSubscriptions
        ]);
    }

    public function sendRenewalInvoice(Patient $patient)
    {
        try {
            DB::beginTransaction();

            // Get expiring subscriptions
            $expiringSubscriptions = $patient->subscriptions()
                ->where('status', 'active')
                ->where('end_date', '<=', now()->addDays(10))
                ->where('end_date', '>=', now())
                ->with('product')
                ->get();

            if ($expiringSubscriptions->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No expiring subscriptions found for this patient.'
                ]);
            }

            // Generate renewal invoice
            $invoiceData = [
                'patient' => $patient,
                'subscriptions' => $expiringSubscriptions,
                'total_amount' => $expiringSubscriptions->sum('total_amount'),
                'invoice_number' => 'REN-' . time() . '-' . $patient->id,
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
                    'message' => 'Your subscription renewal invoice has been sent to your email.',
                    'invoice_number' => $invoiceData['invoice_number'],
                    'total_amount' => $invoiceData['total_amount']
                ],
                'read_at' => null
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Renewal invoice sent successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Error sending renewal invoice: ' . $e->getMessage()
                ]);
            }
        }

        public function bulkRenewalInvoices()
        {
            try {
                DB::beginTransaction();

                // Get all patients with expiring or expired subscriptions
                $patientsWithExpiringSubscriptions = Patient::where(function ($query) {
                    $query->where('subscription_expiry_date', '<=', now()->addDays(10))
                          ->where('subscription_expiry_date', '>=', now())
                          ->orWhere('subscription_expiry_date', '<', now());
                })->with(['subscriptions.product', 'user'])->get();

                $sentCount = 0;

                foreach ($patientsWithExpiringSubscriptions as $patient) {
                    if ($patient->isSubscriptionExpired() || $patient->isSubscriptionExpiringSoon()) {
                        $invoiceData = [
                            'patient' => $patient,
                            'subscriptions' => $patient->subscriptions,
                            'total_amount' => $patient->subscriptions->sum('total_amount'),
                            'invoice_number' => 'BULK-REN-' . time() . '-' . $patient->id,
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

                        $sentCount++;
                    }
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Bulk renewal invoices sent successfully!',
                    'sent_count' => $sentCount
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => 'Error sending bulk renewal invoices: ' . $e->getMessage()
                ]);
            }
        }

        public function viewRenewalInvoice(Patient $patient)
        {
            // Static 6-month renewal invoice data
            $monthly_rate = 299.99; // Static monthly rate
            $total_amount = $monthly_rate * 6; // 6 months
            $tax_rate = 0.085; // 8.5% tax
            $tax_amount = $total_amount * $tax_rate;
            $final_total = $total_amount + $tax_amount;

            $invoiceData = [
                'patient' => $patient,
                'invoice_number' => 'REN-' . time() . '-' . $patient->id,
                'due_date' => now()->addDays(30),
                'monthly_rate' => $monthly_rate,
                'total_amount' => $total_amount,
                'tax_amount' => $tax_amount,
                'final_total' => $final_total
            ];

            return view('admin.patients.renewal-invoice', $invoiceData);
        }

        public function viewDocument(Patient $patient, $type, $filename)
        {
            $documents = $type === 'medical' 
                ? json_decode($patient->medical_documents ?? '[]', true)
                : json_decode($patient->insurance_documents ?? '[]', true);
            
            $document = collect($documents)->firstWhere('filename', $filename);
            
            if (!$document) {
                abort(404, 'Document not found.');
            }
            
            $filePath = storage_path('app/public/' . $document['path']);
            
            if (!file_exists($filePath)) {
                abort(404, 'File not found on server.');
            }
            
            return response()->file($filePath);
        }
    }
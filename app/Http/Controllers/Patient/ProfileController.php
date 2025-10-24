<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $patient = $user->patient;
        
        return view('patient.profile.edit', compact('patient'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $patient = $user->patient;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:patients,email,' . $patient->id,
            'phone' => 'required|string|max:20|regex:/^[\+]?[1-9][\d]{0,15}$/',
            'date_of_birth' => 'nullable|date|before:today',
            'surgery_date' => 'nullable|date|after_or_equal:date_of_birth',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20|regex:/^[0-9]{5}(-[0-9]{4})?$/',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20|regex:/^[\+]?[1-9][\d]{0,15}$/',
            'medical_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif|max:5120', // 5MB max
            'insurance_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif|max:5120', // 5MB max
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'emergency_contact_phone.regex' => 'Please enter a valid emergency contact phone number.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'surgery_date.after_or_equal' => 'Surgery date must be on or after the date of birth.',
            'zip_code.regex' => 'Please enter a valid ZIP code (12345 or 12345-6789).',
            'medical_documents.*.mimes' => 'Medical documents must be PDF or image files (JPG, PNG, GIF).',
            'medical_documents.*.max' => 'Medical documents must not exceed 5MB.',
            'insurance_documents.*.mimes' => 'Insurance documents must be PDF or image files (JPG, PNG, GIF).',
            'insurance_documents.*.max' => 'Insurance documents must not exceed 5MB.',
        ]);

        // Update patient data (exclude subscription_expiry_date as it's read-only)
        $updateData = $request->except(['subscription_expiry_date', 'medical_documents', 'insurance_documents']);
        $patient->update($updateData);

        // Handle file uploads
        if ($request->hasFile('medical_documents')) {
            $this->handleDocumentUpload($request->file('medical_documents'), $patient, 'medical');
        }

        if ($request->hasFile('insurance_documents')) {
            $this->handleDocumentUpload($request->file('insurance_documents'), $patient, 'insurance');
        }

        return redirect()->route('patient.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }

    private function handleDocumentUpload($files, $patient, $type)
    {
        $documents = [];
        
        foreach ($files as $file) {
            $filename = time() . '_' . $type . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('patient-documents/' . $patient->id . '/' . $type, $filename, 'public');
            
            $documents[] = [
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_at' => now()->toISOString(),
            ];
        }
        
        // Update the appropriate column based on document type
        if ($type === 'medical') {
            $existingDocs = json_decode($patient->medical_documents ?? '[]', true);
            $allDocs = array_merge($existingDocs, $documents);
            $patient->update(['medical_documents' => json_encode($allDocs)]);
        } else {
            $existingDocs = json_decode($patient->insurance_documents ?? '[]', true);
            $allDocs = array_merge($existingDocs, $documents);
            $patient->update(['insurance_documents' => json_encode($allDocs)]);
        }
    }

    public function renewalInvoice()
    {
        $user = Auth::user();
        $patient = $user->patient;
        
        // Calculate renewal amount (6 months subscription)
        $monthlyRate = 99.99; // This should come from a config or database
        $totalAmount = $monthlyRate * 6;
        $taxRate = 0.085; // 8.5% tax
        $taxAmount = $totalAmount * $taxRate;
        $finalTotal = $totalAmount + $taxAmount;
        
        return view('patient.renewal-invoice', compact('patient', 'monthlyRate', 'totalAmount', 'taxAmount', 'finalTotal'));
    }

    public function payment()
    {
        $user = Auth::user();
        $patient = $user->patient;
        
        // Calculate renewal amount
        $monthlyRate = 99.99;
        $totalAmount = $monthlyRate * 6;
        $taxRate = 0.085;
        $taxAmount = $totalAmount * $taxRate;
        $finalTotal = $totalAmount + $taxAmount;
        
        return view('patient.payment', compact('patient', 'monthlyRate', 'totalAmount', 'taxAmount', 'finalTotal'));
    }

    public function viewDocument($patientId, $type, $filename)
    {
        $user = Auth::user();
        $patient = $user->patient;
        
        // Ensure the patient can only view their own documents
        if ($patient->id != $patientId) {
            abort(403, 'Unauthorized access to documents.');
        }
        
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

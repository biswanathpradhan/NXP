<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Patient Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('patient.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Patient Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $patient->name) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $patient->email) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone', $patient->phone) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" name="date_of_birth" id="date_of_birth" 
                                    value="{{ old('date_of_birth', $patient->date_of_birth ? $patient->date_of_birth->format('Y-m-d') : '') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('date_of_birth')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="surgery_date" class="block text-sm font-medium text-gray-700">Surgery Date</label>
                                <input type="date" name="surgery_date" id="surgery_date" 
                                    value="{{ old('surgery_date', $patient->surgery_date ? $patient->surgery_date->format('Y-m-d') : '') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('surgery_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subscription_expiry_date" class="block text-sm font-medium text-gray-700">Subscription Expiry Date</label>
                                <input type="date" name="subscription_expiry_date" id="subscription_expiry_date" 
                                    value="{{ old('subscription_expiry_date', $patient->subscription_expiry_date ? $patient->subscription_expiry_date->format('Y-m-d') : '') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm bg-gray-100" readonly>
                                @error('subscription_expiry_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">This field is read-only and managed by your provider</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                            <textarea name="address" id="address" rows="3"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('address', $patient->address) }}</textarea>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700">City</label>
                                <input type="text" name="city" id="city" value="{{ old('city', $patient->city) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="state" class="block text-sm font-medium text-gray-700">State</label>
                                <input type="text" name="state" id="state" value="{{ old('state', $patient->state) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('state')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="zip_code" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code', $patient->zip_code) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('zip_code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <div>
                                <label for="emergency_contact_name" class="block text-sm font-medium text-gray-700">Emergency Contact Name</label>
                                <input type="text" name="emergency_contact_name" id="emergency_contact_name" 
                                    value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('emergency_contact_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="emergency_contact_phone" class="block text-sm font-medium text-gray-700">Emergency Contact Phone</label>
                                <input type="tel" name="emergency_contact_phone" id="emergency_contact_phone" 
                                    value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                @error('emergency_contact_phone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Document Upload Section -->
                        <div class="mt-8 border-t pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Document Management</h3>
                            
                            <!-- Upload New Documents -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div>
                                    <label for="medical_documents" class="block text-sm font-medium text-gray-700">Upload Medical Documents</label>
                                    <input type="file" name="medical_documents[]" id="medical_documents" multiple
                                        accept=".pdf,.jpg,.jpeg,.png,.gif"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <p class="mt-1 text-xs text-gray-500">Upload PDF or image files (JPG, PNG, GIF). Max 5MB per file.</p>
                                    @error('medical_documents')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="insurance_documents" class="block text-sm font-medium text-gray-700">Upload Insurance Documents</label>
                                    <input type="file" name="insurance_documents[]" id="insurance_documents" multiple
                                        accept=".pdf,.jpg,.jpeg,.png,.gif"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <p class="mt-1 text-xs text-gray-500">Upload PDF or image files (JPG, PNG, GIF). Max 5MB per file.</p>
                                    @error('insurance_documents')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Display Uploaded Documents -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Medical Documents -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <h4 class="text-md font-medium text-blue-900 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Medical Documents
                                    </h4>
                                    @php
                                        $medicalDocs = json_decode($patient->medical_documents ?? '[]', true);
                                    @endphp
                                    @if(count($medicalDocs) > 0)
                                        <div class="space-y-2">
                                            @foreach($medicalDocs as $doc)
                                                <div class="flex items-center justify-between bg-white p-2 rounded border">
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                        <span class="text-sm text-gray-700">{{ $doc['original_name'] }}</span>
                                                    </div>
                                                    <a href="{{ route('patient.documents.view', [$patient->id, 'medical', $doc['filename']]) }}" 
                                                       target="_blank" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                        View
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No medical documents uploaded yet.</p>
                                    @endif
                                </div>

                                <!-- Insurance Documents -->
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <h4 class="text-md font-medium text-green-900 mb-3 flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Insurance Documents
                                    </h4>
                                    @php
                                        $insuranceDocs = json_decode($patient->insurance_documents ?? '[]', true);
                                    @endphp
                                    @if(count($insuranceDocs) > 0)
                                        <div class="space-y-2">
                                            @foreach($insuranceDocs as $doc)
                                                <div class="flex items-center justify-between bg-white p-2 rounded border">
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                        <span class="text-sm text-gray-700">{{ $doc['original_name'] }}</span>
                                                    </div>
                                                    <a href="{{ route('patient.documents.view', [$patient->id, 'insurance', $doc['filename']]) }}" 
                                                       target="_blank" 
                                                       class="text-green-600 hover:text-green-800 text-sm font-medium">
                                                        View
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500">No insurance documents uploaded yet.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Subscription Status and Payment Section -->
                        @if($patient->isSubscriptionExpired())
                        <div class="mt-8 border-t pt-6">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-lg font-medium text-red-800">Subscription Expired</h3>
                                        <div class="mt-2 text-sm text-red-700">
                                            <p>Your subscription expired on {{ $patient->subscription_expiry_date->format('M d, Y') }}.</p>
                                            <p class="mt-1">Please renew your subscription to continue receiving your supplements.</p>
                                        </div>
                                        <div class="mt-4 flex space-x-3">
                                            <button type="button" onclick="showRenewalInvoice()" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                                View Renewal Invoice
                                            </button>
                                            <button type="button" onclick="processPayment()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                                Pay Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @elseif($patient->isSubscriptionExpiringSoon())
                        <div class="mt-8 border-t pt-6">
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-lg font-medium text-yellow-800">Subscription Expiring Soon</h3>
                                        <div class="mt-2 text-sm text-yellow-700">
                                            <p>Your subscription expires on {{ $patient->subscription_expiry_date->format('M d, Y') }} ({{ $patient->daysUntilSubscriptionExpiry() }} days).</p>
                                            <p class="mt-1">Consider renewing your subscription to avoid interruption.</p>
                                        </div>
                                        <div class="mt-4 flex space-x-3">
                                            <button type="button" onclick="showRenewalInvoice()" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                                View Renewal Invoice
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('patient.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Back to Dashboard
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showRenewalInvoice() {
            // Open renewal invoice in new window
            window.open('{{ route("patient.renewal-invoice") }}', '_blank', 'width=800,height=600');
        }

        function processPayment() {
            // Redirect to payment processing
            window.location.href = '{{ route("patient.payment") }}';
        }

        // File upload validation
        document.getElementById('medical_documents').addEventListener('change', function(e) {
            validateFiles(e.target.files, 'medical_documents');
        });

        document.getElementById('insurance_documents').addEventListener('change', function(e) {
            validateFiles(e.target.files, 'insurance_documents');
        });

        function validateFiles(files, fieldName) {
            const maxSize = 5 * 1024 * 1024; // 5MB
            const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                // Check file size
                if (file.size > maxSize) {
                    alert(`File "${file.name}" is too large. Maximum size is 5MB.`);
                    document.getElementById(fieldName).value = '';
                    return;
                }
                
                // Check file type
                if (!allowedTypes.includes(file.type)) {
                    alert(`File "${file.name}" is not a valid file type. Please upload PDF or image files only.`);
                    document.getElementById(fieldName).value = '';
                    return;
                }
            }
        }
    </script>
</x-app-layout>

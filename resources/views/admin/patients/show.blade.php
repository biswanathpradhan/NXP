<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Patient Details') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.patients.edit', $patient) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit Patient
                </a>
                <a href="{{ route('admin.patients.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Patient Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Patient Information</h3>
                        
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $patient->name }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $patient->email }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $patient->phone }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $patient->date_of_birth ? $patient->date_of_birth->format('M d, Y') : 'Not set' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Surgery Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $patient->surgery_date ? $patient->surgery_date->format('M d, Y') : 'Not set' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($patient->status === 'active') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($patient->status) }}
                                    </span>
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Subscription Expiry Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($patient->subscription_expiry_date)
                                        {{ $patient->subscription_expiry_date->format('M d, Y') }}
                                        @if($patient->isSubscriptionExpired())
                                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Expired
                                            </span>
                                        @elseif($patient->isSubscriptionExpiringSoon())
                                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                Expiring Soon
                                            </span>
                                        @else
                                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Active
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Not set</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                        
                        <div class="mt-6">
                            <dt class="text-sm font-medium text-gray-500">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $patient->address }}<br>
                                {{ $patient->city }}, {{ $patient->state }} {{ $patient->zip_code }}
                            </dd>
                        </div>

                        @if($patient->emergency_contact_name)
                        <div class="mt-6">
                            <dt class="text-sm font-medium text-gray-500">Emergency Contact</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $patient->emergency_contact_name }}<br>
                                {{ $patient->emergency_contact_phone }}
                            </dd>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Subscription Status -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Subscription Status</h3>
                        
                        @php
                            $expiringSubscriptions = $patient->subscriptions()
                                ->where('status', 'active')
                                ->where('end_date', '<=', now()->addDays(10))
                                ->where('end_date', '>=', now())
                                ->count();
                            $expiredSubscriptions = $patient->subscriptions()
                                ->where('status', 'active')
                                ->where('end_date', '<', now())
                                ->count();
                        @endphp
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Total Subscriptions</p>
                                    <p class="text-xs text-gray-500">{{ $patient->subscriptions->count() }} active</p>
                                </div>
                                <span class="text-2xl font-bold text-gray-900">{{ $patient->subscriptions->count() }}</span>
                            </div>
                            
                            @if($expiredSubscriptions > 0)
                            <div class="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                                <div>
                                    <p class="text-sm font-medium text-red-900">Expired Subscriptions</p>
                                    <p class="text-xs text-red-600">Requires immediate attention</p>
                                </div>
                                <span class="text-2xl font-bold text-red-900">{{ $expiredSubscriptions }}</span>
                            </div>
                            @endif
                            
                            @if($expiringSubscriptions > 0)
                            <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                                <div>
                                    <p class="text-sm font-medium text-yellow-900">Expiring Soon</p>
                                    <p class="text-xs text-yellow-600">Within 10 days</p>
                                </div>
                                <span class="text-2xl font-bold text-yellow-900">{{ $expiringSubscriptions }}</span>
                            </div>
                            @endif
                            
                            @if($expiredSubscriptions == 0 && $expiringSubscriptions == 0)
                            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">
                                <div>
                                    <p class="text-sm font-medium text-green-900">All Subscriptions Active</p>
                                    <p class="text-xs text-green-600">No immediate action needed</p>
                                </div>
                                <svg class="h-8 w-8 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Subscriptions -->
            @if($patient->subscriptions && $patient->subscriptions->count() > 0)
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Active Subscriptions</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($patient->subscriptions as $subscription)
                        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                            <h4 class="text-sm font-medium text-gray-900">{{ $subscription->product->name }}</h4>
                            <p class="text-xs text-gray-500 mt-1">Next delivery: {{ $subscription->next_delivery_date ? $subscription->next_delivery_date->format('M d, Y') : 'N/A' }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                                Active
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Payments -->
            @if($patient->payments && $patient->payments->count() > 0)
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Payments</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment #</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($patient->payments->take(5) as $payment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $payment->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $payment->created_at->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($payment->status === 'completed') bg-green-100 text-green-800
                                            @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Patient Documents -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Patient Documents</h3>
                    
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
                                                <div>
                                                    <span class="text-sm text-gray-700">{{ $doc['original_name'] }}</span>
                                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($doc['uploaded_at'])->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                            <a href="{{ route('admin.patients.documents.view', [$patient->id, 'medical', $doc['filename']]) }}" 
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
                                                <div>
                                                    <span class="text-sm text-gray-700">{{ $doc['original_name'] }}</span>
                                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($doc['uploaded_at'])->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                            <a href="{{ route('admin.patients.documents.view', [$patient->id, 'insurance', $doc['filename']]) }}" 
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
            </div>
        </div>
    </div>
</x-app-layout>

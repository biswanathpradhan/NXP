<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Patient Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">
                            Welcome to your patient portal, {{ $patient->name }}!
                        </h3>
                        <div class="mt-2 text-sm text-blue-700">
                            <p>Manage your supplement subscriptions and track your recovery journey.</p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('patient.profile.edit') }}" class="block p-4 bg-blue-50 rounded-lg border border-blue-200 hover:bg-blue-100 transition duration-150 ease-in-out">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-blue-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Update Profile</p>
                                    <p class="text-xs text-gray-500">Manage your information</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('patient.profile.edit') }}" class="block p-4 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition duration-150 ease-in-out">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">View Documents</p>
                                    <p class="text-xs text-gray-500">Manage your documents</p>
                                </div>
                            </div>
                        </a>

                        <a href="mailto:support@hslabs.com" class="block p-4 bg-purple-50 rounded-lg border border-purple-200 hover:bg-purple-100 transition duration-150 ease-in-out">
                            <div class="flex items-center">
                                <svg class="h-6 w-6 text-purple-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Contact Support</p>
                                    <p class="text-xs text-gray-500">Get help when needed</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Notifications and Recent Payments in Two Columns -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Notifications -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <svg class="h-5 w-5 text-blue-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-2H4v2zm0-4h6v-2H4v2zm0-4h6V9H4v2zm0-4h6V5H4v2zm0-4h6V1H4v2z" />
                            </svg>
                            Notifications
                            @if($unread_count > 0)
                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    {{ $unread_count }} new
                                </span>
                            @endif
                        </h3>
                        @if($notifications->count() > 0)
                            <div class="space-y-3">
                                @foreach($notifications as $notification)
                                <div class="p-4 rounded-lg border {{ $notification->isRead() ? 'bg-gray-50 border-gray-200' : 'bg-blue-50 border-blue-200' }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $notification->data['message'] ?? 'New notification' }}</p>
                                            @if(isset($notification->data['invoice_number']))
                                                <p class="text-xs text-gray-500 mt-1">Invoice: {{ $notification->data['invoice_number'] }}</p>
                                            @endif
                                            @if(isset($notification->data['total_amount']))
                                                <p class="text-xs text-gray-500">Amount: ${{ number_format($notification->data['total_amount'], 2) }}</p>
                                            @endif
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <span class="text-xs text-gray-500">{{ $notification->created_at->format('M d, Y') }}</span>
                                            @if(!$notification->isRead())
                                                <button onclick="markAsRead({{ $notification->id }})" class="ml-2 text-blue-600 hover:text-blue-800 text-xs">Mark as read</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No notifications at this time.</p>
                        @endif
                    </div>
                </div>

                <!-- Recent Payments -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Payments</h3>
                        @if($recent_payments->count() > 0)
                            <div class="space-y-3">
                                @foreach($recent_payments as $payment)
                                <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Payment #{{ $payment->id }}</p>
                                        <p class="text-xs text-gray-500">{{ $payment->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($payment->amount, 2) }}</p>
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($payment->status === 'completed') bg-green-100 text-green-800
                                            @elseif($payment->status === 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No payments found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Patient Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filters and Bulk Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <!-- Filters -->
                        <div class="flex flex-wrap gap-4">
                            <div>
                                <label for="status_filter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Status</label>
                                <select id="status_filter" onchange="filterByStatus()" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Patients</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div>
                                <label for="subscription_filter" class="block text-sm font-medium text-gray-700 mb-1">Filter by Subscription</label>
                                <select id="subscription_filter" onchange="filterBySubscription()" class="border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">All Subscriptions</option>
                                    <option value="active">Active</option>
                                    <option value="expired">Expired</option>
                                    <option value="expiring_soon">Expiring Soon</option>
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button onclick="clearFilters()" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                                    Clear Filters
                                </button>
                            </div>
                        </div>
                        
                        <!-- Bulk Actions -->
                        <div>
                            <button onclick="sendBulkRenewalInvoices()" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Send Renewal Invoices
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Patient</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Surgery Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscriptions</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscription Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscription Expiry Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($patients as $patient)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $patient->name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $patient->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $patient->email }}</div>
                                        <div class="text-sm text-gray-500">{{ $patient->phone }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $patient->surgery_date ? $patient->surgery_date->format('M d, Y') : 'Not set' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $patient->subscriptions_count ?? 0 }} active
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $subscriptionStatus = $patient->getSubscriptionStatus();
                                        @endphp
                                        @if($subscriptionStatus === 'expired')
                                            <div class="flex flex-col">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 mb-1">
                                                    Expired
                                                </span>
                                                <span class="text-xs text-red-600">Subscription has expired</span>
                                            </div>
                                        @elseif($subscriptionStatus === 'expiring_soon')
                                            <div class="flex flex-col">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 mb-1">
                                                    Expiring Soon
                                                </span>
                                                <span class="text-xs text-yellow-600">Expires in {{ $patient->daysUntilSubscriptionExpiry() }} days</span>
                                            </div>
                                        @else
                                            <div class="flex flex-col">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 mb-1">
                                                    Active
                                                </span>
                                                <span class="text-xs text-green-600">Subscription is active</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($patient->subscription_expiry_date)
                                            <div class="text-sm">
                                                <div class="font-medium">{{ $patient->subscription_expiry_date->format('M d, Y') }}</div>
                                                <div class="text-xs text-gray-500">
                                                    @if($patient->isSubscriptionExpired())
                                                        Expired {{ $patient->subscription_expiry_date->diffForHumans() }}
                                                    @elseif($patient->subscription_expiry_date->isToday())
                                                        Expires Today
                                                    @else
                                                        Expires in {{ $patient->daysUntilSubscriptionExpiry() }} days
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-gray-400">Not set</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            @if($patient->status === 'active') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($patient->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex flex-col space-y-1">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.patients.show', $patient) }}" class="text-blue-600 hover:text-blue-900 text-xs">View</a>
                                                <a href="{{ route('admin.patients.edit', $patient) }}" class="text-green-600 hover:text-green-900 text-xs">Edit</a>
                                            </div>
                                            @if($patient->isSubscriptionExpired() || $patient->isSubscriptionExpiringSoon())
                                                <div class="flex flex-col space-y-1">
                                                    <button onclick="generateRenewalInvoice({{ $patient->id }})" class="text-purple-600 hover:text-purple-900 text-xs font-medium">
                                                        📧 Send Renewal Invoice
                                                    </button>
                                                    <a href="{{ route('admin.patients.renewal-invoice', $patient) }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-xs font-medium">
                                                        📄 View Invoice
                                                    </a>
                                                </div>
                                            @endif
                                            <form method="POST" action="{{ route('admin.patients.destroy', $patient) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 text-xs" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">No patients found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $patients->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Renewal Invoice Modal -->
    <div id="renewalModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Generate Renewal Invoice</h3>
                    <div id="renewalContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" id="sendRenewalBtn" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Send Renewal Invoice
                    </button>
                    <button type="button" id="cancelRenewalBtn" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function generateRenewalInvoice(patientId) {
            // Show modal
            document.getElementById('renewalModal').classList.remove('hidden');
            
            // Load patient data
            fetch(`/admin/patients/${patientId}/renewal-data`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('renewalContent').innerHTML = `
                        <div class="mb-4">
                            <h4 class="font-medium text-gray-900">Patient: ${data.patient.name}</h4>
                            <p class="text-sm text-gray-600">Email: ${data.patient.email}</p>
                        </div>
                        <div class="mb-4">
                            <h5 class="font-medium text-gray-900 mb-2">Expiring Subscriptions:</h5>
                            <div class="space-y-2">
                                ${data.expiringSubscriptions.map(sub => `
                                    <div class="flex justify-between items-center p-2 bg-yellow-50 rounded">
                                        <span class="text-sm">${sub.product.name}</span>
                                        <span class="text-sm font-medium">Expires: ${sub.end_date}</span>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    `;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('renewalContent').innerHTML = '<p class="text-red-600">Error loading patient data.</p>';
                });
        }

        // Close modal
        document.getElementById('cancelRenewalBtn').addEventListener('click', function() {
            document.getElementById('renewalModal').classList.add('hidden');
        });

        // Send renewal invoice
        document.getElementById('sendRenewalBtn').addEventListener('click', function() {
            const patientId = this.dataset.patientId;
            if (!patientId) return;

            fetch(`/admin/patients/${patientId}/send-renewal`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Renewal invoice sent successfully!');
                    document.getElementById('renewalModal').classList.add('hidden');
                    location.reload();
                } else {
                    alert('Error sending renewal invoice: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error sending renewal invoice.');
            });
        });

        // Bulk renewal invoice functions
        function sendBulkRenewalInvoices() {
            if (confirm('This will send renewal invoices to ALL patients with expiring or expired subscriptions. Continue?')) {
                fetch('/admin/patients/bulk-renewal', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Bulk renewal completed! ${data.sent_count} invoices sent successfully.`);
                        location.reload();
                    } else {
                        alert('Error sending bulk renewal invoices: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error sending bulk renewal invoices.');
                });
            }
        }

        // Filter functions
        function filterByStatus() {
            const statusFilter = document.getElementById('status_filter').value;
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const statusCell = row.querySelector('td:nth-child(7)'); // Status column
                if (statusCell) {
                    const statusText = statusCell.textContent.trim().toLowerCase();
                    if (statusFilter === '' || statusText.includes(statusFilter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }

        function filterBySubscription() {
            const subscriptionFilter = document.getElementById('subscription_filter').value;
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const subscriptionCell = row.querySelector('td:nth-child(5)'); // Subscription Status column
                if (subscriptionCell) {
                    const subscriptionText = subscriptionCell.textContent.trim().toLowerCase();
                    if (subscriptionFilter === '' || 
                        (subscriptionFilter === 'active' && subscriptionText.includes('active')) ||
                        (subscriptionFilter === 'expired' && subscriptionText.includes('expired')) ||
                        (subscriptionFilter === 'expiring_soon' && subscriptionText.includes('expiring'))) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        }

        function clearFilters() {
            document.getElementById('status_filter').value = '';
            document.getElementById('subscription_filter').value = '';
            
            // Show all rows
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                row.style.display = '';
            });
        }
    </script>
</x-app-layout>

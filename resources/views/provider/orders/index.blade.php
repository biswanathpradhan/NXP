<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Orders') }}
            </h2>
            <a href="{{ route('provider.orders.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create New Order
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($orders->count() > 0)
                        <!-- Bulk Actions -->
                        <div class="mb-4 flex justify-between items-center">
                            <div class="flex items-center space-x-4">
                                <label class="flex items-center">
                                    <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" onchange="toggleSelectAll()">
                                    <span class="ml-2 text-sm text-gray-700">Select All</span>
                                </label>
                                <button type="button" id="bulkCancelBtn" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded disabled:bg-gray-400 disabled:cursor-not-allowed" onclick="bulkCancelOrders()" disabled>
                                    Cancel Selected
                                </button>
                            </div>
                            <div class="text-sm text-gray-500">
                                <span id="selectedCount">0</span> orders selected
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="selectAllHeader" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" onchange="toggleSelectAll()">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order #</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($orders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($order->status === 'pending')
                                                <input type="checkbox" class="order-checkbox rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" 
                                                       value="{{ $order->id }}" onchange="updateBulkActions()">
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $order->order_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status === 'completed') bg-green-100 text-green-800
                                                @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->items->count() }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <a href="{{ route('provider.orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                            @if($order->status === 'pending')
                                                <form method="POST" action="{{ route('provider.orders.cancel', $order) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-6">
                            {{ $orders->links() }}
                        </div>

                        <!-- Bulk Cancel Form (Hidden) -->
                        <form id="bulkCancelForm" method="POST" action="{{ route('provider.orders.bulk-cancel') }}" style="display: none;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="order_ids" id="bulkOrderIds">
                        </form>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No orders</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new order.</p>
                            <div class="mt-6">
                                <a href="{{ route('provider.orders.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Create New Order
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSelectAll() {
            const selectAllCheckbox = document.getElementById('selectAll');
            const selectAllHeaderCheckbox = document.getElementById('selectAllHeader');
            const orderCheckboxes = document.querySelectorAll('.order-checkbox');
            
            const isChecked = selectAllCheckbox.checked || selectAllHeaderCheckbox.checked;
            
            // Sync both select all checkboxes
            selectAllCheckbox.checked = isChecked;
            selectAllHeaderCheckbox.checked = isChecked;
            
            // Check/uncheck all order checkboxes
            orderCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            
            updateBulkActions();
        }

        function updateBulkActions() {
            const orderCheckboxes = document.querySelectorAll('.order-checkbox:checked');
            const bulkCancelBtn = document.getElementById('bulkCancelBtn');
            const selectedCount = document.getElementById('selectedCount');
            
            const selectedCountValue = orderCheckboxes.length;
            selectedCount.textContent = selectedCountValue;
            
            // Enable/disable bulk cancel button
            if (selectedCountValue > 0) {
                bulkCancelBtn.disabled = false;
                bulkCancelBtn.classList.remove('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                bulkCancelBtn.classList.add('bg-red-600', 'hover:bg-red-700');
            } else {
                bulkCancelBtn.disabled = true;
                bulkCancelBtn.classList.add('disabled:bg-gray-400', 'disabled:cursor-not-allowed');
                bulkCancelBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
            }
            
            // Update select all checkboxes
            const allOrderCheckboxes = document.querySelectorAll('.order-checkbox');
            const selectAllCheckbox = document.getElementById('selectAll');
            const selectAllHeaderCheckbox = document.getElementById('selectAllHeader');
            
            if (selectedCountValue === 0) {
                selectAllCheckbox.checked = false;
                selectAllHeaderCheckbox.checked = false;
            } else if (selectedCountValue === allOrderCheckboxes.length) {
                selectAllCheckbox.checked = true;
                selectAllHeaderCheckbox.checked = true;
            } else {
                selectAllCheckbox.checked = false;
                selectAllHeaderCheckbox.checked = false;
            }
        }

        function bulkCancelOrders() {
            const orderCheckboxes = document.querySelectorAll('.order-checkbox:checked');
            const orderIds = Array.from(orderCheckboxes).map(checkbox => checkbox.value);
            
            if (orderIds.length === 0) {
                alert('Please select at least one order to cancel.');
                return;
            }
            
            const confirmMessage = `Are you sure you want to cancel ${orderIds.length} order(s)?\n\nThis action cannot be undone.`;
            
            if (confirm(confirmMessage)) {
                // Set the order IDs in the hidden input
                document.getElementById('bulkOrderIds').value = orderIds.join(',');
                
                // Submit the form
                document.getElementById('bulkCancelForm').submit();
            }
        }
    </script>
</x-app-layout>

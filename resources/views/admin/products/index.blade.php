<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gradient">Product Management</h2>
                <p class="mt-1 text-sm text-gray-600">Manage your product catalog and inventory</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Add New Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters and Search -->
            <div class="card mb-6">
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Search -->
                        <div class="form-group">
                            <label for="search" class="form-label">Search Products</label>
                            <input type="text" 
                                   id="search" 
                                   placeholder="Search by name, SKU, or description..."
                                   class="form-control">
                        </div>
                        
                        <!-- Status Filter -->
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        
                        <!-- Stock Filter -->
                        <div class="form-group">
                            <label for="stock" class="form-label">Stock Level</label>
                            <select id="stock" class="form-control">
                                <option value="">All Stock Levels</option>
                                <option value="low">Low Stock</option>
                                <option value="out">Out of Stock</option>
                                <option value="good">Good Stock</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="table-container">
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-left">Product</th>
                                <th class="text-left">SKU</th>
                                <th class="text-left">Price</th>
                                <th class="text-left">Stock</th>
                                <th class="text-left">Status</th>
                                <th class="text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">{{ $product->sku }}</span>
                                    </td>
                                    <td>
                                        <div class="font-semibold text-gray-900">${{ number_format($product->price, 2) }}</div>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="text-sm font-medium text-gray-900">{{ $product->stock_quantity }}</div>
                                            @if($product->stock_quantity <= $product->min_stock_level)
                                                <span class="ml-2 badge badge-warning">Low</span>
                                            @elseif($product->stock_quantity == 0)
                                                <span class="ml-2 badge badge-danger">Out</span>
                                            @else
                                                <span class="ml-2 badge badge-success">Good</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Min: {{ $product->min_stock_level }} | Max: {{ $product->max_stock_level }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($product->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex items-center space-x-2">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.products.edit', $product) }}" 
                                               class="btn btn-outline btn-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit
                                            </a>
                                            
                                            <!-- Adjust Stock Button -->
                                            <button onclick="adjustStock({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})" 
                                                    class="btn btn-warning btn-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                                </svg>
                                                Adjust Stock
                                            </button>
                                            
                                            <!-- Delete Button -->
                                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" 
                                                  class="inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                                            <p class="text-gray-500 mb-4">Get started by creating your first product.</p>
                                            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                                Add First Product
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Adjust Stock Modal -->
    <div id="stockModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Adjust Stock</h3>
                    <form id="stockForm" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label class="form-label">Product</label>
                            <input type="text" id="productName" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="newStock" class="form-label">New Stock Quantity</label>
                            <input type="number" 
                                   id="newStock" 
                                   name="stock_quantity" 
                                   min="0" 
                                   class="form-control" 
                                   required>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" 
                                    onclick="closeStockModal()" 
                                    class="btn btn-outline">
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Update Stock
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function adjustStock(productId, productName, currentStock) {
            document.getElementById('productName').value = productName;
            document.getElementById('newStock').value = currentStock;
            document.getElementById('stockForm').action = `/admin/products/${productId}/adjust-stock`;
            document.getElementById('stockModal').classList.remove('hidden');
        }

        function closeStockModal() {
            document.getElementById('stockModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('stockModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStockModal();
            }
        });
    </script>
</x-app-layout>
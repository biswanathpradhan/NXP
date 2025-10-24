<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Create New Order') }}
            </h2>
            <a href="{{ route('provider.orders.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Back to Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('provider.orders.store') }}" id="orderForm">
                        @csrf
                        
                        <!-- Product Selection -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Select Products</h3>
                                <div class="flex space-x-2">
                                    <button type="button" onclick="openProductPopup()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Browse All Products
                                    </button>
                                    <button type="button" onclick="selectAllInStock()" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        Select All In-Stock
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Selected Products -->
                            <div id="selectedProducts" class="space-y-3">
                                <!-- Products will be displayed here when selected -->
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Information</h3>
                            
                            <!-- Same Address Checkbox -->
                            <div class="mb-4">
                                <label class="flex items-center">
                                    <input type="checkbox" id="sameAddress" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" onchange="toggleSameAddress()">
                                    <span class="ml-2 text-sm text-gray-700">Use same address for billing and shipping</span>
                                </label>
                            </div>
                            
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Shipping Address -->
                                <div>
                                    <h4 class="text-md font-medium text-gray-800 mb-3">Shipping Address *</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <label for="shipping_street" class="block text-sm font-medium text-gray-700">Street Address</label>
                                            <input type="text" name="shipping_street" id="shipping_street" value="{{ old('shipping_street') }}" required
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            @error('shipping_street')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                                                <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('shipping_city')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label for="shipping_state" class="block text-sm font-medium text-gray-700">State</label>
                                                <input type="text" name="shipping_state" id="shipping_state" value="{{ old('shipping_state') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('shipping_state')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="shipping_zip" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                                <input type="text" name="shipping_zip" id="shipping_zip" value="{{ old('shipping_zip') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('shipping_zip')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label for="shipping_country" class="block text-sm font-medium text-gray-700">Country</label>
                                                <input type="text" name="shipping_country" id="shipping_country" value="{{ old('shipping_country', 'USA') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('shipping_country')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Billing Address -->
                                <div>
                                    <h4 class="text-md font-medium text-gray-800 mb-3">Billing Address *</h4>
                                    <div class="space-y-3">
                                        <div>
                                            <label for="billing_street" class="block text-sm font-medium text-gray-700">Street Address</label>
                                            <input type="text" name="billing_street" id="billing_street" value="{{ old('billing_street', $provider->address ?? '') }}" required
                                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            @error('billing_street')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="billing_city" class="block text-sm font-medium text-gray-700">City</label>
                                                <input type="text" name="billing_city" id="billing_city" value="{{ old('billing_city', $provider->city ?? '') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('billing_city')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label for="billing_state" class="block text-sm font-medium text-gray-700">State</label>
                                                <input type="text" name="billing_state" id="billing_state" value="{{ old('billing_state', $provider->state ?? '') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('billing_state')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label for="billing_zip" class="block text-sm font-medium text-gray-700">ZIP Code</label>
                                                <input type="text" name="billing_zip" id="billing_zip" value="{{ old('billing_zip', $provider->zip_code ?? '') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('billing_zip')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                            <div>
                                                <label for="billing_country" class="block text-sm font-medium text-gray-700">Country</label>
                                                <input type="text" name="billing_country" id="billing_country" value="{{ old('billing_country', 'USA') }}" required
                                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                                @error('billing_country')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-8">
                            <label for="notes" class="block text-sm font-medium text-gray-700">Order Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-gray-50 rounded-lg p-6 mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h3>
                            <div id="selectedProducts" class="space-y-2">
                                <!-- Products will be displayed here when selected -->
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="space-y-2">
                                    <div class="flex justify-between text-sm">
                                        <span>Subtotal:</span>
                                        <span id="orderSubtotal">$0.00</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span>Tax (8.5%):</span>
                                        <span id="orderTax">$0.00</span>
                                    </div>
                                    <div class="flex justify-between text-lg font-medium pt-2 border-t border-gray-300">
                                    <span>Total:</span>
                                    <span id="orderTotal">$0.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4">
                            <a href="{{ route('provider.orders.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" id="submitBtn" disabled>
                                Create Order
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Selection Modal -->
    <div id="productModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Select Products</h3>
                        <button onclick="closeProductPopup()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Search and Filter -->
                    <div class="mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="productSearch" class="block text-sm font-medium text-gray-700">Search Products</label>
                                <input type="text" id="productSearch" placeholder="Search by name or SKU..." 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    onkeyup="filterProducts()">
                            </div>
                            <div>
                                <label for="categoryFilter" class="block text-sm font-medium text-gray-700">Category</label>
                                <select id="categoryFilter" onchange="filterProducts()" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">All Categories</option>
                                    <option value="supplements">Supplements</option>
                                    <option value="vitamins">Vitamins</option>
                                    <option value="protein">Protein</option>
                                    <option value="recovery">Recovery</option>
                                </select>
                            </div>
                            <div>
                                <label for="stockFilter" class="block text-sm font-medium text-gray-700">Stock Status</label>
                                <select id="stockFilter" onchange="filterProducts()" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                    <option value="">All Products</option>
                                    <option value="in-stock">In Stock Only</option>
                                    <option value="low-stock">Low Stock</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Products Grid -->
                    <div id="productsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 max-h-96 overflow-y-auto">
                        @foreach($products as $product)
                        <div class="border rounded-lg p-4 product-card-modal" 
                             data-product-id="{{ $product->id }}" 
                             data-name="{{ strtolower($product->name) }}"
                             data-sku="{{ strtolower($product->sku) }}"
                             data-category="{{ strtolower($product->category) }}"
                             data-stock="{{ $product->stock_quantity }}"
                             data-price="{{ $product->wholesale_price }}">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-medium text-gray-900">{{ $product->name }}</h4>
                                <span class="text-sm text-gray-500">${{ number_format($product->wholesale_price, 2) }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">{{ $product->description }}</p>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs text-gray-500 product-sku">SKU: {{ $product->sku }}</span>
                                <span class="text-xs {{ $product->stock_quantity > 10 ? 'text-green-600' : 'text-yellow-600' }}">
                                    Stock: {{ $product->stock_quantity }}
                                </span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <input type="checkbox" class="product-checkbox-modal rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" 
                                    onchange="toggleProductModal({{ $product->id }})">
                                <label class="text-sm text-gray-700">Add to order</label>
                            </div>
                            <div class="mt-2 product-quantity-modal" style="display: none;">
                                <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                <input type="number" min="1" max="{{ $product->stock_quantity }}" value="1" 
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    onchange="updateProductQuantity({{ $product->id }})">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="addSelectedProducts()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Add Selected Products
                    </button>
                    <button type="button" onclick="closeProductPopup()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let selectedProducts = {};
        let allProducts = {};

        // Initialize products data
        document.addEventListener('DOMContentLoaded', function() {
            // Store all products data
            document.querySelectorAll('.product-card-modal').forEach(card => {
                const productId = card.dataset.productId;
                allProducts[productId] = {
                    id: productId,
                    name: card.querySelector('h4').textContent,
                    price: parseFloat(card.dataset.price),
                    stock: parseInt(card.dataset.stock),
                    sku: card.querySelector('.product-sku').textContent.replace('SKU: ', ''),
                    category: card.dataset.category
                };
            });
            // Don't call updateOrderSummary here as selectedProducts is empty
        });

        // Product popup functions
        function openProductPopup() {
            document.getElementById('productModal').classList.remove('hidden');
        }

        function closeProductPopup() {
            document.getElementById('productModal').classList.add('hidden');
            // Reset modal selections
            document.querySelectorAll('.product-checkbox-modal').forEach(checkbox => {
                checkbox.checked = false;
            });
            document.querySelectorAll('.product-quantity-modal').forEach(div => {
                div.style.display = 'none';
            });
        }

        function toggleProductModal(productId) {
            const checkbox = document.querySelector(`[data-product-id="${productId}"] .product-checkbox-modal`);
            const quantityDiv = document.querySelector(`[data-product-id="${productId}"] .product-quantity-modal`);
            const card = document.querySelector(`[data-product-id="${productId}"]`);
            
            if (checkbox.checked) {
                quantityDiv.style.display = 'block';
                card.classList.add('ring-2', 'ring-blue-500');
            } else {
                quantityDiv.style.display = 'none';
                card.classList.remove('ring-2', 'ring-blue-500');
            }
        }

        function updateProductQuantity(productId) {
            const quantityInput = document.querySelector(`[data-product-id="${productId}"] .product-quantity-modal input`);
            const maxStock = parseInt(document.querySelector(`[data-product-id="${productId}"]`).dataset.stock);
            
            if (parseInt(quantityInput.value) > maxStock) {
                quantityInput.value = maxStock;
                alert(`Maximum available stock: ${maxStock}`);
            }
        }

        function addSelectedProducts() {
            const selectedCheckboxes = document.querySelectorAll('.product-checkbox-modal:checked');
            selectedCheckboxes.forEach(checkbox => {
                const card = checkbox.closest('.product-card-modal');
                const productId = card.dataset.productId;
                const quantity = parseInt(card.querySelector('.product-quantity-modal input').value);
                
                if (selectedProducts[productId]) {
                    selectedProducts[productId].quantity += quantity;
                } else {
                    selectedProducts[productId] = {
                        ...allProducts[productId],
                        quantity: quantity
                    };
                }
            });
            updateOrderSummary();
            closeProductPopup();
        }

        function selectAllInStock() {
            // Add all in-stock products to selection
            Object.values(allProducts).forEach(product => {
                if (product.stock > 0) {
                    if (selectedProducts[product.id]) {
                        selectedProducts[product.id].quantity += 1;
                    } else {
                        selectedProducts[product.id] = {
                            ...product,
                            quantity: 1
                        };
                    }
                }
            });
            updateOrderSummary();
        }


        function removeProduct(productId) {
            delete selectedProducts[productId];
            updateOrderSummary();
        }

        function updateProductQuantityInOrder(productId, quantity) {
            if (selectedProducts[productId]) {
                const maxStock = allProducts[productId].stock;
                if (quantity > maxStock) {
                    quantity = maxStock;
                    alert(`Maximum available stock: ${maxStock}`);
                }
                selectedProducts[productId].quantity = quantity;
                updateOrderSummary();
            }
        }

        function updateOrderSummary() {
            const container = document.getElementById('selectedProducts');
            let subtotal = 0;
            let html = '';


            if (Object.keys(selectedProducts).length === 0) {
                html = ''; // No message when no products selected
            } else {
                Object.values(selectedProducts).forEach(product => {
                    const productSubtotal = product.price * product.quantity;
                    subtotal += productSubtotal;
                    
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">${product.name}</h4>
                                <p class="text-sm text-gray-600">SKU: ${product.sku} | Stock: ${product.stock}</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <label class="text-sm text-gray-700">Qty:</label>
                                <input type="number" min="1" max="${product.stock}" value="${product.quantity}" 
                                    class="w-16 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                    onchange="updateProductQuantityInOrder(${product.id}, this.value)">
                                <span class="text-sm font-medium text-gray-900">$${productSubtotal.toFixed(2)}</span>
                                <button onclick="removeProduct(${product.id})" class="text-red-600 hover:text-red-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                    </div>
                `;
            });
            }

            // Calculate tax and total
            const taxRate = 0.085; // 8.5% tax
            const tax = subtotal * taxRate;
            const total = subtotal + tax;

            // Update the display
            container.innerHTML = html;
            document.getElementById('orderSubtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('orderTax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('orderTotal').textContent = `$${total.toFixed(2)}`;
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = subtotal === 0;
        }

        // Filter functions
        function filterProducts() {
            const searchTerm = document.getElementById('productSearch').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value.toLowerCase();
            const stockFilter = document.getElementById('stockFilter').value;
            
            document.querySelectorAll('.product-card-modal').forEach(card => {
                const name = card.dataset.name;
                const sku = card.dataset.sku;
                const category = card.dataset.category;
                const stock = parseInt(card.dataset.stock);
                
                let show = true;
                
                // Search filter
                if (searchTerm && !name.includes(searchTerm) && !sku.includes(searchTerm)) {
                    show = false;
                }
                
                // Category filter
                if (categoryFilter && category !== categoryFilter) {
                    show = false;
                }
                
                // Stock filter
                if (stockFilter === 'in-stock' && stock <= 0) {
                    show = false;
                } else if (stockFilter === 'low-stock' && stock > 10) {
                    show = false;
                }
                
                card.style.display = show ? 'block' : 'none';
            });
        }

        function toggleSameAddress() {
            const sameAddressCheckbox = document.getElementById('sameAddress');
            
            if (sameAddressCheckbox.checked) {
                // Copy shipping to billing
                document.getElementById('billing_street').value = document.getElementById('shipping_street').value;
                document.getElementById('billing_city').value = document.getElementById('shipping_city').value;
                document.getElementById('billing_state').value = document.getElementById('shipping_state').value;
                document.getElementById('billing_zip').value = document.getElementById('shipping_zip').value;
                document.getElementById('billing_country').value = document.getElementById('shipping_country').value;
                
                // Make billing fields read-only
                ['billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country'].forEach(id => {
                    document.getElementById(id).readOnly = true;
                    document.getElementById(id).classList.add('bg-gray-100');
                });
            } else {
                // Make billing fields editable
                ['billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country'].forEach(id => {
                    document.getElementById(id).readOnly = false;
                    document.getElementById(id).classList.remove('bg-gray-100');
                });
            }
        }

        // Form submission
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (Object.keys(selectedProducts).length === 0) {
                alert('Please select at least one product.');
                return false;
            }
            
            const items = Object.values(selectedProducts).map(product => ({
                product_id: product.id,
                quantity: product.quantity
            }));
            
            const subtotal = Object.values(selectedProducts).reduce((sum, product) => 
                sum + (product.price * product.quantity), 0);
            const taxRate = 0.085; // 8.5% tax
            const tax = subtotal * taxRate;
            const totalAmount = subtotal + tax;
            
            // Show confirmation dialog
            const confirmMessage = `Are you sure you want to create this order?\n\nSubtotal: $${subtotal.toFixed(2)}\nTax (8.5%): $${tax.toFixed(2)}\nTotal: $${totalAmount.toFixed(2)}\nItems: ${items.length}`;
            
            if (confirm(confirmMessage)) {
                // Add hidden inputs for items
                items.forEach((item, index) => {
                    const productIdInput = document.createElement('input');
                    productIdInput.type = 'hidden';
                    productIdInput.name = `items[${index}][product_id]`;
                    productIdInput.value = item.product_id;
                    this.appendChild(productIdInput);
                    
                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'hidden';
                    quantityInput.name = `items[${index}][quantity]`;
                    quantityInput.value = item.quantity;
                    this.appendChild(quantityInput);
                });
                
                
                // Submit the form
                this.submit();
            }

            return false;
        });
    </script>
</x-app-layout>

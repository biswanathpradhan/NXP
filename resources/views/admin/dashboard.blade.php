<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-bold text-gradient">
                Admin Dashboard
            </h2>
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Last updated: {{ now()->format('M d, Y H:i') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Providers -->
                <a href="{{ route('admin.providers.index') }}" class="stat-card fade-in-up hover:scale-105 transition-all duration-200 cursor-pointer hover:shadow-lg">
                    <div class="stat-icon stat-icon-primary">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="stat-number">{{ $totalProviders }}</div>
                    <div class="stat-label">Total Providers</div>
                </a>

                <!-- Total Patients -->
                <a href="{{ route('admin.patients.index') }}" class="stat-card fade-in-up hover:scale-105 transition-all duration-200 cursor-pointer hover:shadow-lg" style="animation-delay: 0.1s">
                    <div class="stat-icon stat-icon-success">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="stat-number">{{ $totalPatients }}</div>
                    <div class="stat-label">Total Patients</div>
                </a>

                <!-- Total Products -->
                <a href="{{ route('admin.products.index') }}" class="stat-card fade-in-up hover:scale-105 transition-all duration-200 cursor-pointer hover:shadow-lg" style="animation-delay: 0.2s">
                    <div class="stat-icon stat-icon-warning">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="stat-number">{{ $totalProducts }}</div>
                    <div class="stat-label">Total Products</div>
                </a>

                <!-- Low Stock Alerts -->
                <div class="stat-card fade-in-up" style="animation-delay: 0.3s">
                    <div class="stat-icon stat-icon-info">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                    </div>
                    <div class="stat-number">{{ $lowStockCount }}</div>
                    <div class="stat-label">Low Stock Items</div>
                </div>
            </div>


            <!-- Recent Activity & Low Stock Alerts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Orders -->
                <div class="card fade-in-up" style="animation-delay: 0.4s">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    </div>
                    <div class="card-body">
                        @if($recentOrders->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentOrders as $order)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900">Order #{{ $order->id }}</p>
                                            <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                                            <span class="badge badge-success">{{ ucfirst($order->status) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-gray-500">No recent orders</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Low Stock Alerts -->
                <div class="card fade-in-up" style="animation-delay: 0.5s">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Low Stock Alerts</h3>
                    </div>
                    <div class="card-body">
                        @if($allLowStockItems->count() > 0)
                            <div class="space-y-3">
                                @foreach($allLowStockItems as $item)
                                    <div class="flex items-center justify-between p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $item['product']->name }}</p>
                                            <p class="text-sm text-gray-600">Current: {{ $item['quantity'] }} units</p>
                                            <p class="text-xs text-gray-500">
                                                @if($item['type'] === 'inventory' && $item['provider'])
                                                    Provider: {{ $item['provider']->clinic_name }}
                                                @else
                                                    Product Stock
                                                @endif
                                                | Location: {{ $item['location'] }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            @if($item['quantity'] <= 0)
                                                <span class="badge bg-red-100 text-red-800">Out of Stock</span>
                                            @else
                                                <span class="badge badge-warning">Low Stock</span>
                                            @endif
                                            <p class="text-sm text-gray-600">Min: {{ $item['min_stock_level'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-green-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-green-600 font-medium">All products are well stocked!</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
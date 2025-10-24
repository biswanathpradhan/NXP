<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-medium text-gray-900">{{ $product->name }}</h3>
                                <span class="text-sm text-gray-500">{{ $product->category }}</span>
                            </div>
                            
                            <p class="text-sm text-gray-600 mb-4">{{ $product->description }}</p>
                            
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">SKU:</span>
                                    <span class="text-sm text-gray-900">{{ $product->sku }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Wholesale Price:</span>
                                    <span class="text-sm text-gray-900 font-medium">${{ number_format($product->wholesale_price, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm font-medium text-gray-700">Retail Price:</span>
                                    <span class="text-sm text-gray-900">${{ number_format($product->retail_price, 2) }}</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Profit Margin:</span>
                                    <span class="font-medium text-green-600">
                                        {{ number_format((($product->retail_price - $product->wholesale_price) / $product->wholesale_price) * 100, 1) }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($products->count() === 0)
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No products available</h3>
                            <p class="mt-1 text-sm text-gray-500">Please contact HSL LABS for product availability.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Patient;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Get overall statistics
        $totalProviders = Provider::count();
        $totalPatients = Patient::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');

        // Get recent orders
        $recentOrders = Order::with(['provider', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        // Get low stock items from inventory table
        $lowStockInventory = Inventory::with(['product', 'provider'])
            ->whereColumn('quantity', '<=', 'min_stock_level')
            ->get();

        // Get products that are out of stock or low stock at product level
        $lowStockProducts = Product::where('track_stock', true)
            ->where(function($query) {
                $query->whereColumn('stock_quantity', '<=', 'min_stock_level')
                      ->orWhere('stock_quantity', '<=', 0);
            })
            ->get();

        // Combine both low stock sources
        $allLowStockItems = collect();
        
        // Add inventory items
        foreach ($lowStockInventory as $inventory) {
            $allLowStockItems->push([
                'type' => 'inventory',
                'product' => $inventory->product,
                'provider' => $inventory->provider,
                'quantity' => $inventory->quantity,
                'min_stock_level' => $inventory->min_stock_level,
                'location' => $inventory->location ?? 'Main Warehouse'
            ]);
        }
        
        // Add product-level low stock items
        foreach ($lowStockProducts as $product) {
            $allLowStockItems->push([
                'type' => 'product',
                'product' => $product,
                'provider' => null,
                'quantity' => $product->stock_quantity,
                'min_stock_level' => $product->min_stock_level,
                'location' => 'Product Stock'
            ]);
        }

        // Get low stock count
        $lowStockCount = $allLowStockItems->count();

        // Get top providers by order count
        $topProviders = Provider::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProviders', 
            'totalPatients', 
            'totalProducts', 
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalRevenue',
            'recentOrders', 
            'allLowStockItems', 
            'lowStockCount',
            'topProviders'
        ));
    }
}
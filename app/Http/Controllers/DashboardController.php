<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect based on user role
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isPatient()) {
            return redirect()->route('patient.dashboard');
        } elseif ($user->isProvider()) {
            return $this->providerDashboard($user);
        }
        
        // Default fallback
        return redirect()->route('login');
    }
    
    private function providerDashboard($user)
    {
        $provider = $user->provider;
        
        // If user doesn't have a provider record, create one
        if (!$provider) {
            $provider = \App\Models\Provider::create([
                'user_id' => $user->id,
                'contact_name' => $user->name,
                'email' => $user->email,
                'phone' => '000-000-0000', // Will be updated in profile
                'clinic_name' => 'Your Clinic Name', // Will be updated in profile
                'license_number' => 'TBD-' . $user->id . '-' . time(), // Unique license number
                'address' => 'To be updated', // Will be updated in profile
                'city' => 'To be updated', // Will be updated in profile
                'state' => 'To be updated', // Will be updated in profile
                'zip_code' => '00000', // Will be updated in profile
                'license_expiry_date' => now()->addYear(), // Default expiry date
                'status' => 'active',
            ]);
        }

        // Get statistics
        $stats = [
            'total_orders' => Order::where('provider_id', $provider->id)->count(),
            'pending_orders' => Order::where('provider_id', $provider->id)->where('status', 'pending')->count(),
            'completed_orders' => Order::where('provider_id', $provider->id)->where('status', 'completed')->count(),
            'total_spent' => Order::where('provider_id', $provider->id)->sum('total_amount'),
            'available_products' => Product::where('status', 'active')->count(),
        ];

        // Get recent orders
        $recent_orders = Order::where('provider_id', $provider->id)
            ->with(['items.product'])
            ->latest()
            ->take(5)
            ->get();

        // Get low stock inventory
        $low_stock_items = $provider->inventory()
            ->with('product')
            ->whereColumn('quantity', '<=', 'min_stock_level')
            ->get();

        return view('dashboard', compact('stats', 'recent_orders', 'low_stock_items', 'provider'));
    }
}
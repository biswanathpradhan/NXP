<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderController extends Controller
{
    public function index()
    {
        $providers = Provider::with(['user', 'orders', 'inventory'])
            ->withCount(['orders', 'inventory'])
            ->orderBy('clinic_name')
            ->paginate(15);

        return view('admin.providers.index', compact('providers'));
    }

    public function show(Provider $provider)
    {
        $provider->load(['user', 'orders.items.product', 'inventory.product']);
        
        return view('admin.providers.show', compact('provider'));
    }

    public function edit(Provider $provider)
    {
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $request->validate([
            'clinic_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:providers,email,' . $provider->id,
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:100|unique:providers,license_number,' . $provider->id,
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'license_expiry_date' => 'required|date',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $provider->update($request->all());

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider updated successfully!');
    }

    public function destroy(Provider $provider)
    {
        $provider->delete();

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider deleted successfully!');
    }
}
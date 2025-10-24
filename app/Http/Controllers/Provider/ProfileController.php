<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $provider = $user->provider;
        
        return view('provider.profile.edit', compact('provider'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $provider = $user->provider;

        $request->validate([
            'clinic_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:providers,email,' . $provider->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'license_number' => 'required|string|max:100',
            'license_expiry_date' => 'required|date|after:today',
        ]);

        $provider->update($request->all());

        return redirect()->route('provider.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}

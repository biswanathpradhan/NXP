<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Provider;
use App\Models\Patient;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:provider,patient'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            // Create records based on user role
            if ($request->role === 'provider') {
                Provider::create([
                    'user_id' => $user->id,
                    'contact_name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'clinic_name' => 'Your Clinic Name', // Will be updated in profile
                    'license_number' => 'TBD-' . $user->id . '-' . time(), // Unique license number
                    'address' => 'To be updated', // Will be updated in profile
                    'city' => 'To be updated', // Will be updated in profile
                    'state' => 'To be updated', // Will be updated in profile
                    'zip_code' => '00000', // Will be updated in profile
                    'license_expiry_date' => now()->addYear(), // Default expiry date
                    'status' => 'active',
                ]);
            } elseif ($request->role === 'patient') {
                Patient::create([
                    'user_id' => $user->id,
                    'provider_id' => null, // Patients can register independently
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => 'To be updated', // Will be updated in profile
                    'city' => 'To be updated', // Will be updated in profile
                    'state' => 'To be updated', // Will be updated in profile
                    'zip_code' => '00000', // Will be updated in profile
                    'status' => 'active',
                ]);
            }

            event(new Registered($user));
            Auth::login($user);
        });

        return redirect(route('dashboard', absolute: false));
    }
}

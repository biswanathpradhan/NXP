<?php

namespace Database\Seeders;

use App\Models\Provider;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'HSL Labs Admin',
            'email' => 'admin@hsllabs.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample provider
        $provider = Provider::create([
            'license_number' => 'MD-2024-001',
            'clinic_name' => 'Beverly Hills Plastic Surgery',
            'contact_name' => 'Dr. Sarah Johnson',
            'email' => 'dr.johnson@beverlyhillsps.com',
            'phone' => '(555) 123-4567',
            'address' => '123 Rodeo Drive',
            'city' => 'Beverly Hills',
            'state' => 'CA',
            'zip_code' => '90210',
            'country' => 'US',
            'status' => 'active',
            'license_expiry_date' => now()->addYear(),
        ]);

        // Create provider user account
        $providerUser = User::create([
            'name' => 'Dr. Sarah Johnson',
            'email' => 'dr.johnson@beverlyhillsps.com',
            'password' => Hash::make('password'),
            'role' => 'provider',
        ]);

        // Associate user with provider
        $provider->update(['user_id' => $providerUser->id]);

        // Create another provider
        $provider2 = Provider::create([
            'license_number' => 'MD-2024-002',
            'clinic_name' => 'Miami Aesthetics Center',
            'contact_name' => 'Dr. Carlos Rodriguez',
            'email' => 'dr.rodriguez@miamiaesthetics.com',
            'phone' => '(305) 555-0123',
            'address' => '456 Ocean Drive',
            'city' => 'Miami',
            'state' => 'FL',
            'zip_code' => '33139',
            'country' => 'US',
            'status' => 'active',
            'license_expiry_date' => now()->addYear(),
        ]);

        // Create provider user account
        $providerUser2 = User::create([
            'name' => 'Dr. Carlos Rodriguez',
            'email' => 'dr.rodriguez@miamiaesthetics.com',
            'password' => Hash::make('password'),
            'role' => 'provider',
        ]);

        // Associate user with provider
        $provider2->update(['user_id' => $providerUser2->id]);
    }
}
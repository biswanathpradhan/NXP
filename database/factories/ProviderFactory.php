<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Provider>
 */
class ProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'license_number' => 'MD-' . $this->faker->year() . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'clinic_name' => $this->faker->company() . ' Plastic Surgery',
            'contact_name' => 'Dr. ' . $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->streetAddress(),
            'city' => $this->faker->city(),
            'state' => $this->faker->stateAbbr(),
            'zip_code' => $this->faker->postcode(),
            'country' => 'US',
            'status' => 'active',
            'license_expiry_date' => $this->faker->dateTimeBetween('+1 year', '+3 years'),
        ];
    }
}

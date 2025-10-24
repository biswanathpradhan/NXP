<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'WH' . now()->format('Ymd') . $this->faker->unique()->numberBetween(1000, 9999),
            'status' => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered', 'cancelled']),
            'total_amount' => $this->faker->randomFloat(2, 100, 5000),
            'shipping_address' => $this->faker->address(),
            'billing_address' => $this->faker->address(),
            'notes' => $this->faker->optional()->sentence(),
            'ordered_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}

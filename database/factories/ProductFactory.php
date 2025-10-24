<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'HSL ' . $this->faker->words(2, true) . ' Supplement',
            'description' => $this->faker->sentence(10),
            'sku' => 'HSL-' . $this->faker->unique()->bothify('???-###'),
            'wholesale_price' => $this->faker->randomFloat(2, 20, 100),
            'retail_price' => $this->faker->randomFloat(2, 40, 200),
            'category' => $this->faker->randomElement(['Recovery', 'Collagen', 'Vitamins', 'Omega-3', 'Antioxidants']),
            'status' => 'active',
            'supplier_info' => [
                'supplier' => 'HSL Labs',
                'contact' => 'supply@hsllabs.com',
                'lead_time' => '3-5 business days'
            ],
        ];
    }
}

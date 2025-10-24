<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'HSL Recovery Plus',
                'description' => 'Advanced recovery supplement for post-surgical healing',
                'sku' => 'HSL-RP-001',
                'wholesale_price' => 45.00,
                'retail_price' => 89.99,
                'category' => 'Recovery',
                'status' => 'active',
                'supplier_info' => json_encode([
                    'supplier' => 'HSL Labs',
                    'contact' => 'supply@hsllabs.com',
                    'lead_time' => '3-5 business days'
                ]),
            ],
            [
                'name' => 'HSL Collagen Boost',
                'description' => 'Premium collagen supplement for skin health',
                'sku' => 'HSL-CB-002',
                'wholesale_price' => 38.50,
                'retail_price' => 79.99,
                'category' => 'Collagen',
                'status' => 'active',
                'supplier_info' => json_encode([
                    'supplier' => 'HSL Labs',
                    'contact' => 'supply@hsllabs.com',
                    'lead_time' => '3-5 business days'
                ]),
            ],
            [
                'name' => 'HSL Vitamin Complex',
                'description' => 'Essential vitamins for optimal health',
                'sku' => 'HSL-VC-003',
                'wholesale_price' => 25.00,
                'retail_price' => 49.99,
                'category' => 'Vitamins',
                'status' => 'active',
                'supplier_info' => json_encode([
                    'supplier' => 'HSL Labs',
                    'contact' => 'supply@hsllabs.com',
                    'lead_time' => '3-5 business days'
                ]),
            ],
            [
                'name' => 'HSL Omega-3 Premium',
                'description' => 'High-quality omega-3 fatty acids',
                'sku' => 'HSL-O3-004',
                'wholesale_price' => 42.00,
                'retail_price' => 84.99,
                'category' => 'Omega-3',
                'status' => 'active',
                'supplier_info' => json_encode([
                    'supplier' => 'HSL Labs',
                    'contact' => 'supply@hsllabs.com',
                    'lead_time' => '3-5 business days'
                ]),
            ],
            [
                'name' => 'HSL Antioxidant Blend',
                'description' => 'Powerful antioxidant formula for cellular protection',
                'sku' => 'HSL-AB-005',
                'wholesale_price' => 35.00,
                'retail_price' => 69.99,
                'category' => 'Antioxidants',
                'status' => 'active',
                'supplier_info' => json_encode([
                    'supplier' => 'HSL Labs',
                    'contact' => 'supply@hsllabs.com',
                    'lead_time' => '3-5 business days'
                ]),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Provider $provider;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->user = User::factory()->create([
            'role' => 'provider',
        ]);
        
        $this->provider = Provider::factory()->create([
            'user_id' => $this->user->id,
        ]);
        
        $this->product = Product::factory()->create([
            'name' => 'Test Product',
            'wholesale_price' => 50.00,
            'retail_price' => 100.00,
        ]);
    }

    /** @test */
    public function provider_can_create_wholesale_order()
    {
        $orderData = [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 5,
                ],
            ],
            'shipping_address' => '123 Test Street, Test City, TC 12345',
            'billing_address' => '123 Test Street, Test City, TC 12345',
            'notes' => 'Test order',
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/provider/orders', $orderData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'order' => [
                    'id',
                    'order_number',
                    'status',
                    'total_amount',
                    'items',
                ],
            ]);

        $this->assertDatabaseHas('orders', [
            'provider_id' => $this->provider->id,
            'status' => 'pending',
            'total_amount' => 250.00, // 5 * 50.00
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => $this->product->id,
            'quantity' => 5,
            'unit_price' => 50.00,
            'total_price' => 250.00,
        ]);
    }

    /** @test */
    public function provider_can_view_their_orders()
    {
        // Create an order
        $order = Order::factory()->create([
            'provider_id' => $this->provider->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/provider/orders');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'orders' => [
                    'data' => [
                        '*' => [
                            'id',
                            'order_number',
                            'status',
                            'total_amount',
                        ],
                    ],
                ],
                'summary',
            ]);
    }

    /** @test */
    public function provider_can_view_specific_order()
    {
        $order = Order::factory()->create([
            'provider_id' => $this->provider->id,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/provider/orders/{$order->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'order' => [
                    'id',
                    'order_number',
                    'status',
                    'total_amount',
                    'items',
                ],
            ]);
    }

    /** @test */
    public function provider_can_cancel_pending_order()
    {
        $order = Order::factory()->create([
            'provider_id' => $this->provider->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->patchJson("/provider/orders/{$order->id}/cancel");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Order cancelled successfully',
            ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);
    }

    /** @test */
    public function provider_cannot_cancel_non_pending_order()
    {
        $order = Order::factory()->create([
            'provider_id' => $this->provider->id,
            'status' => 'shipped',
        ]);

        $response = $this->actingAs($this->user)
            ->patchJson("/provider/orders/{$order->id}/cancel");

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Only pending orders can be cancelled',
            ]);
    }

    /** @test */
    public function provider_can_view_available_products()
    {
        $response = $this->actingAs($this->user)
            ->getJson('/provider/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'products' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'sku',
                        'wholesale_price',
                        'retail_price',
                    ],
                ],
            ]);
    }

    /** @test */
    public function order_creation_requires_authentication()
    {
        $orderData = [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 5,
                ],
            ],
            'shipping_address' => '123 Test Street',
            'billing_address' => '123 Test Street',
        ];

        $response = $this->postJson('/provider/orders', $orderData);

        $response->assertStatus(401);
    }

    /** @test */
    public function order_creation_validates_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/provider/orders', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'items',
                'shipping_address',
                'billing_address',
            ]);
    }

    /** @test */
    public function order_creation_validates_product_exists()
    {
        $orderData = [
            'items' => [
                [
                    'product_id' => 999, // Non-existent product
                    'quantity' => 5,
                ],
            ],
            'shipping_address' => '123 Test Street',
            'billing_address' => '123 Test Street',
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/provider/orders', $orderData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['items.0.product_id']);
    }
}
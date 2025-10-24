<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'sku',
        'wholesale_price',
        'retail_price',
        'category',
        'status',
        'supplier_info',
    ];

    protected $casts = [
        'wholesale_price' => 'decimal:2',
        'retail_price' => 'decimal:2',
    ];

    /**
     * Get all inventory items for this product
     */
    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get all order items for this product
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get all subscription items for this product
     */
    public function subscriptionItems(): HasMany
    {
        return $this->hasMany(SubscriptionItem::class);
    }

    /**
     * Check if product is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get profit margin percentage
     */
    public function getProfitMargin(): float
    {
        if ($this->wholesale_price == 0) {
            return 0;
        }

        return (($this->retail_price - $this->wholesale_price) / $this->wholesale_price) * 100;
    }
}

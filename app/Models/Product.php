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
        'stock_quantity',
        'min_stock_level',
        'max_stock_level',
        'track_stock',
    ];

    protected $casts = [
        'wholesale_price' => 'decimal:2',
        'retail_price' => 'decimal:2',
        'track_stock' => 'boolean',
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

    /**
     * Check if product is low in stock
     */
    public function isLowStock(): bool
    {
        if (!$this->track_stock) {
            return false;
        }

        return $this->stock_quantity <= $this->min_stock_level;
    }

    /**
     * Check if product is out of stock
     */
    public function isOutOfStock(): bool
    {
        if (!$this->track_stock) {
            return false;
        }

        return $this->stock_quantity <= 0;
    }

    /**
     * Get stock status
     */
    public function getStockStatus(): string
    {
        if (!$this->track_stock) {
            return 'Not Tracked';
        }

        if ($this->isOutOfStock()) {
            return 'Out of Stock';
        }

        if ($this->isLowStock()) {
            return 'Low Stock';
        }

        return 'In Stock';
    }

    /**
     * Adjust stock quantity
     */
    public function adjustStock(int $quantity, string $reason = 'Manual adjustment'): void
    {
        if (!$this->track_stock) {
            return;
        }

        $this->stock_quantity = max(0, $this->stock_quantity + $quantity);
        $this->save();
    }
}

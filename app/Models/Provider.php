<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_number',
        'clinic_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
        'status',
        'license_expiry_date',
    ];

    protected $casts = [
        'license_expiry_date' => 'date',
    ];

    /**
     * Get the user account associated with this provider
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all patients for this provider
     */
    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Get all orders for this provider
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get all inventory items for this provider
     */
    public function inventory(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    /**
     * Get all staff members for this provider
     */
    public function staff(): HasMany
    {
        return $this->hasMany(ProviderStaff::class);
    }

    /**
     * Check if provider is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if provider license is valid
     */
    public function isLicenseValid(): bool
    {
        return $this->license_expiry_date && $this->license_expiry_date->isFuture();
    }
}

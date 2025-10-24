<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider_id',
        'name',
        'email',
        'phone',
        'date_of_birth',
        'surgery_date',
        'address',
        'city',
        'state',
        'zip_code',
        'emergency_contact_name',
        'emergency_contact_phone',
        'status',
        'subscription_expiry_date',
        'documents',
        'medical_documents',
        'insurance_documents',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'surgery_date' => 'date',
        'subscription_expiry_date' => 'date',
    ];

    /**
     * Get the user that owns this patient
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the provider that owns this patient
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get all subscriptions for this patient
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get all payments for this patient
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get active subscriptions for this patient
     */
    public function activeSubscriptions(): HasMany
    {
        return $this->subscriptions()->where('status', 'active');
    }

    /**
     * Check if patient has active subscription
     */
    public function hasActiveSubscription(): bool
    {
        return $this->activeSubscriptions()->exists();
    }

    /**
     * Get days until surgery
     */
    public function daysUntilSurgery(): int
    {
        if (!$this->surgery_date) {
            return 0;
        }

        return now()->diffInDays($this->surgery_date, false);
    }

    /**
     * Check if subscription is expired
     */
    public function isSubscriptionExpired(): bool
    {
        if (!$this->subscription_expiry_date) {
            return false;
        }

        return $this->subscription_expiry_date->isPast();
    }

    /**
     * Check if subscription is expiring soon (within 10 days)
     */
    public function isSubscriptionExpiringSoon(): bool
    {
        if (!$this->subscription_expiry_date) {
            return false;
        }

        return $this->subscription_expiry_date->isFuture() && 
               now()->diffInDays($this->subscription_expiry_date) <= 10;
    }

    /**
     * Get subscription status
     */
    public function getSubscriptionStatus(): string
    {
        if ($this->isSubscriptionExpired()) {
            return 'expired';
        } elseif ($this->isSubscriptionExpiringSoon()) {
            return 'expiring_soon';
        } else {
            return 'active';
        }
    }

    /**
     * Get days until subscription expires
     */
    public function daysUntilSubscriptionExpiry(): int
    {
        if (!$this->subscription_expiry_date) {
            return 0;
        }

        return now()->diffInDays($this->subscription_expiry_date, false);
    }
}

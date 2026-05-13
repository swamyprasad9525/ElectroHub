<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'discount',
        'min_order',
        'max_uses',
        'used_count',
        'expires_at',
        'is_active',
    ];

    protected $casts = [
        'discount'   => 'float',
        'min_order'  => 'float',
        'is_active'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->max_uses > 0 && $this->used_count >= $this->max_uses) {
            return false;
        }
        return true;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal < $this->min_order) {
            return 0;
        }

        if ($this->type === 'percent') {
            return round(($subtotal * $this->discount) / 100, 2);
        }

        // flat discount
        return min($this->discount, $subtotal);
    }

    public function getDiscountLabelAttribute(): string
    {
        if ($this->type === 'percent') {
            return $this->discount . '% OFF';
        }
        return '₹' . number_format($this->discount, 0) . ' OFF';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'name', 'type', 'value', 'min_purchase', 'max_discount', 'usage_limit', 'used_count', 'expires_at', 'is_active'])]
class Voucher extends Model
{
    public function isCurrentlyUsable(float $subtotal): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return $subtotal >= (float) $this->min_purchase;
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->isCurrentlyUsable($subtotal) || $subtotal <= 0) {
            return 0.0;
        }

        $discount = $this->type === 'percentage'
            ? round($subtotal * ((float) $this->value / 100), 2)
            : (float) $this->value;

        if ($this->max_discount !== null && (float) $this->max_discount > 0) {
            $discount = min($discount, (float) $this->max_discount);
        }

        return min($subtotal, max(0.0, round($discount, 2)));
    }

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'max_discount' => 'decimal:2',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
}

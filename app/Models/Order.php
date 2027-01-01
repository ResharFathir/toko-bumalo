<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'payment_url', 'return_amount', 'due_at', 'proof_note', 'return_status', 'return_reason', 'bank_details',
    'user_id',
    'order_number',
    'customer_name',
    'phone',
    'address',
    'notes',
    'shipping_method',
    'courier_name',
    'tracking_number',
    'tracking_url',
    'shipping_cost',
    'voucher_code',
    'discount_amount',
    'payment_method',
    'payment_status',
    'payment_proof',
    'status',
    'subtotal',
    'total',
])]
class Order extends Model
{
    public const REFUND_SQL = "CASE WHEN return_status = 'Selesai' THEN return_amount ELSE 0 END";

    public function netTotal(): float
    {
        return $this->grandTotal() - ($this->return_status === 'Selesai' ? (float) $this->return_amount : 0);
    }

    public const STATUS_LABELS = [
        'pending' => 'Menunggu konfirmasi',
        'confirmed' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public const PAYMENT_STATUS_LABELS = [
        'pending' => 'Menunggu konfirmasi',
        'paid' => 'Lunas',
        'refunded' => 'Dikembalikan',
    ];

    public function statusLabel(): string
    {
        if ($this->shipping_method === 'pickup' && $this->status === 'shipped') {
            return 'Siap diambil';
        }

        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUS_LABELS[$this->payment_status] ?? $this->payment_status;
    }

    public function grandTotal(): float
    {
        if ((float) $this->total > 0) {
            return (float) $this->total;
        }

        return max(0.0, (float) $this->subtotal + (float) $this->shipping_cost - (float) $this->discount_amount);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }
}

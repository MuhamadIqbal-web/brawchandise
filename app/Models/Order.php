<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_number', 'user_id', 'customer_name', 'customer_phone',
        'shipping_address', 'shipping_city', 'shipping_cost', 'notes', 'total_amount', 'payment_proof', 'status', 
        'customer_email', 'rejection_reason', 'shipping_courier', 'tracking_number', 'shipped_at', 'refunded_at'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'invoice_number';
    }

    public const STATUSES = [
    'pending_payment' => 'Menunggu Pembayaran',
    'pending_verification' => 'Menunggu Verifikasi',
    'processing' => 'Diproses',
    'shipped' => 'Dikirim',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
];

public function getStatusLabelAttribute(): string
{
    return self::STATUSES[$this->status] ?? $this->status;
}

public static function normalizePhone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone);

    return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
}

protected function casts(): array
{
    return [
        'shipped_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];
}

public function getIsPickupAttribute(): bool
{
    return str_starts_with((string) $this->shipping_address, 'Ambil di kampus');
}
public function getNeedsRefundAttribute(): bool
{
    return $this->status === 'cancelled' && $this->payment_proof && ! $this->refunded_at;
}

public function scopeNeedsRefund($query)
{
    return $query->where('status', 'cancelled')
        ->whereNotNull('payment_proof')
        ->whereNull('refunded_at');
}
}
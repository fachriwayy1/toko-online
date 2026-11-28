<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_LABELS = [
        'pending'    => 'Menunggu pembayaran',
        'paid'       => 'Sudah dibayar',
        'processing' => 'Diproses',
        'shipped'    => 'Dikirim',
        'completed'  => 'Selesai',
        'cancelled'  => 'Dibatalkan',
        'expired'    => 'Kedaluwarsa',
    ];

    protected $fillable = [
        'order_code', 'user_id', 'total', 'shipping_address', 'status', 'snap_token',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
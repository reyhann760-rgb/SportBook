<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'method', 'amount', 'status', 'reference', 'paid_at'];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public const METHODS = [
        'bca_va' => 'Virtual Account BCA',
        'mandiri_va' => 'Virtual Account Mandiri',
        'gopay' => 'GoPay',
        'ovo' => 'OVO',
        'qris' => 'QRIS',
        'venue' => 'Bayar di Tempat',
    ];

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? $this->method;
    }
}

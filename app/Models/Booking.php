<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'code', 'user_id', 'court_id', 'play_date', 'start_hour', 'end_hour',
        'total_price', 'status', 'notes',
    ];

    protected function casts(): array
    {
        return ['play_date' => 'date'];
    }

    public static function generateCode(): string
    {
        do {
            $code = 'SB-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());
        return $code;
    }

    /** Batalkan otomatis booking yang belum dibayar lebih dari 60 menit. */
    public static function expireStale(): void
    {
        static::where('status', 'pending')
            ->where('created_at', '<', now()->subMinutes(60))
            ->whereDoesntHave('payment')
            ->update(['status' => 'cancelled']);
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function court(): BelongsTo { return $this->belongsTo(Court::class); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }

    public function timeLabel(): string
    {
        return sprintf('%02d:00 - %02d:00', $this->start_hour, $this->end_hour);
    }

    public function statusLabel(): string
    {
        return ['pending' => 'Menunggu Pembayaran', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$this->status] ?? $this->status;
    }

    public function isPaid(): bool
    {
        return $this->payment?->status === 'paid';
    }

    public function startsAt(): \Illuminate\Support\Carbon
    {
        return $this->play_date->copy()->setTime($this->start_hour, 0);
    }
}

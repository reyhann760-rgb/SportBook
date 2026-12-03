<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    protected $fillable = ['venue_id', 'category_id', 'name', 'price_per_hour', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function venue(): BelongsTo { return $this->belongsTo(Venue::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }

    /** Jam (int) yang sudah terpakai pada tanggal tertentu. */
    public function bookedHours(string $date): array
    {
        $hours = [];
        $this->bookings()
            ->whereDate('play_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get(['start_hour', 'end_hour'])
            ->each(function ($b) use (&$hours) {
                for ($h = $b->start_hour; $h < $b->end_hour; $h++) {
                    $hours[] = $h;
                }
            });
        return $hours;
    }

    public function isFree(string $date, int $start, int $end): bool
    {
        return ! $this->bookings()
            ->whereDate('play_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where('start_hour', '<', $end)
            ->where('end_hour', '>', $start)
            ->exists();
    }
}

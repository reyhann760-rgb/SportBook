<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Stats
{
    /**
     * Pendapatan per hari (booking dengan pembayaran lunas) untuk N hari terakhir.
     * @return array{labels: array, values: array}
     */
    public static function revenueByDay(int $days = 14, ?int $ownerId = null): array
    {
        $from = now()->subDays($days - 1)->startOfDay();

        $rows = Booking::query()
            ->whereDate('play_date', '>=', $from->toDateString())
            ->whereDate('play_date', '<=', now()->toDateString())
            ->whereHas('payment', fn ($p) => $p->where('status', 'paid'))
            ->when($ownerId, fn ($q) => $q->whereHas('court.venue', fn ($v) => $v->where('owner_id', $ownerId)))
            ->get(['play_date', 'total_price'])
            ->groupBy(fn ($b) => $b->play_date->toDateString())
            ->map(fn (Collection $g) => (int) $g->sum('total_price'));

        return self::fill($from, $days, $rows);
    }

    /** Jumlah booking (non-batal) per hari untuk N hari terakhir. */
    public static function bookingsByDay(int $days = 14, ?int $ownerId = null): array
    {
        $from = now()->subDays($days - 1)->startOfDay();

        $rows = Booking::query()
            ->where('status', '!=', 'cancelled')
            ->whereDate('play_date', '>=', $from->toDateString())
            ->whereDate('play_date', '<=', now()->toDateString())
            ->when($ownerId, fn ($q) => $q->whereHas('court.venue', fn ($v) => $v->where('owner_id', $ownerId)))
            ->get(['play_date'])
            ->groupBy(fn ($b) => $b->play_date->toDateString())
            ->map(fn (Collection $g) => $g->count());

        return self::fill($from, $days, $rows);
    }

    /** Distribusi booking per kategori olahraga (30 hari terakhir). */
    public static function bookingsByCategory(?int $ownerId = null): array
    {
        $rows = Booking::with('court.category')
            ->where('status', '!=', 'cancelled')
            ->whereDate('play_date', '>=', now()->subDays(30)->toDateString())
            ->when($ownerId, fn ($q) => $q->whereHas('court.venue', fn ($v) => $v->where('owner_id', $ownerId)))
            ->get()
            ->groupBy(fn ($b) => $b->court->category->name)
            ->map->count()
            ->sortDesc();

        return ['labels' => $rows->keys()->values()->all(), 'values' => $rows->values()->all()];
    }

    private static function fill(Carbon $from, int $days, Collection $rows): array
    {
        $labels = [];
        $values = [];
        for ($i = 0; $i < $days; $i++) {
            $d = $from->copy()->addDays($i);
            $labels[] = $d->format('d M');
            $values[] = (int) ($rows[$d->toDateString()] ?? 0);
        }
        return ['labels' => $labels, 'values' => $values];
    }
}

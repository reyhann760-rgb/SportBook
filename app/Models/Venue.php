<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Str;

class Venue extends Model
{
    protected $fillable = [
        'owner_id', 'name', 'slug', 'city', 'address', 'description', 'facilities',
        'phone', 'image', 'open_hour', 'close_hour', 'status',
    ];

    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_id'); }
    public function courts(): HasMany { return $this->hasMany(Court::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
    public function bookings(): HasManyThrough { return $this->hasManyThrough(Booking::class, Court::class); }

    public function scopeActive($q) { return $q->where('status', 'active'); }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'venue';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }
        return str_starts_with($this->image, 'http') ? $this->image : asset('storage/'.$this->image);
    }

    public function minPrice(): ?int
    {
        return $this->courts->where('is_active', true)->min('price_per_hour');
    }

    public function avgRating(): float
    {
        return round((float) $this->reviews->avg('rating'), 1);
    }

    public function facilityList(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->facilities))));
    }

    /** Kategori olahraga utama (dari lapangan pertama). */
    public function primaryCategory(): ?Category
    {
        return $this->courts->first()?->category;
    }
}

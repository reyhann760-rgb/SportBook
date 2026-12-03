<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'is_active'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }

    public function roleLabel(): string
    {
        return ['admin' => 'Administrator', 'owner' => 'Pemilik Lapangan', 'customer' => 'Pelanggan'][$this->role] ?? $this->role;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'owner' => route('owner.dashboard'),
            default => route('customer.dashboard'),
        };
    }

    public function venues(): HasMany { return $this->hasMany(Venue::class, 'owner_id'); }
    public function bookings(): HasMany { return $this->hasMany(Booking::class); }
    public function reviews(): HasMany { return $this->hasMany(Review::class); }
}

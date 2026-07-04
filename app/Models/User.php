<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'preferred_locations', 'preferred_services',
        'booking_reminders_enabled', 'password', 'referral_code', 'referred_by', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferred_locations' => 'array',
            'preferred_services' => 'array',
            'booking_reminders_enabled' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (!$user->referral_code) {
                $user->referral_code = 'SS-' . strtoupper(Str::random(6));
            }
        });
    }

    public function favoriteExperts(): BelongsToMany
    {
        return $this->belongsToMany(Expert::class, 'user_favorite_experts')->withTimestamps();
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ExpertReview::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function expert()
    {
        return $this->hasOne(Expert::class);
    }

    public function hasFavorited(Expert $expert): bool
    {
        return $this->favoriteExperts()->where('expert_id', $expert->id)->exists();
    }
}

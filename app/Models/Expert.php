<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Expert extends Model
{
    protected $fillable = [
        'expert_level_id', 'name', 'slug', 'headline', 'bio',
        'profile_image_url', 'cover_image_url', 'rating_average',
        'reviews_count', 'completed_bookings_count', 'cancellation_rate',
        'response_rate', 'starting_price', 'is_home_available',
        'is_salon_available', 'is_featured', 'is_active',
    ];

    protected $casts = [
        'rating_average' => 'decimal:2',
        'starting_price' => 'decimal:2',
        'is_home_available' => 'boolean',
        'is_salon_available' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function level(): BelongsTo
    {
        return $this->belongsTo(ExpertLevel::class, 'expert_level_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)
            ->withPivot(
                'price',
                'home_price',
                'actual_cost',
                'duration_minutes',
                'prep_minutes',
                'cleanup_minutes',
                'deposit_percent',
                'custom_name',
                'custom_description',
                'image_path',
                'before_care_notes',
                'after_care_notes',
                'included_items',
                'cancellation_policy',
                'sort_order',
                'is_home_available',
                'is_salon_available',
                'is_active'
            )
            ->withTimestamps();
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class)->withTimestamps();
    }

    public function portfolioItems(): HasMany
    {
        return $this->hasMany(ExpertPortfolioItem::class)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ExpertReview::class)->latest('reviewed_at');
    }

    public function availabilitySlots(): HasMany
    {
        return $this->hasMany(ExpertAvailabilitySlot::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vendorClients(): HasMany
    {
        return $this->hasMany(VendorClient::class);
    }

    public function vendorAppointments(): HasMany
    {
        return $this->hasMany(VendorAppointment::class);
    }

    public function vendorExpenses(): HasMany
    {
        return $this->hasMany(VendorExpense::class);
    }

    public function vendorInventory(): HasMany
    {
        return $this->hasMany(VendorInventory::class);
    }

    public function vendorNotes(): HasMany
    {
        return $this->hasMany(VendorNote::class);
    }

    public function vendorSetting()
    {
        return $this->hasOne(VendorSetting::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(VendorSocialLink::class)->orderBy('sort_order');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(VendorStaff::class);
    }

    public function posSales(): HasMany
    {
        return $this->hasMany(VendorPosSale::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(VendorPackage::class);
    }

    public function cancellationPolicy()
    {
        return $this->hasOne(VendorCancellationPolicy::class);
    }

    public function messageTemplates(): HasMany
    {
        return $this->hasMany(VendorMessageTemplate::class);
    }

    public function waitlistEntries(): HasMany
    {
        return $this->hasMany(VendorWaitlistEntry::class);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(VendorPayout::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(VendorNotification::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('experts.is_active', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    public function scopeHomeAvailable(Builder $q): Builder
    {
        return $q->where('is_home_available', true);
    }

    public function scopeSalonAvailable(Builder $q): Builder
    {
        return $q->where('is_salon_available', true);
    }

    public function scopeByLevel(Builder $q, string $levelKey): Builder
    {
        return $q->whereHas('level', fn ($l) => $l->where('key', $levelKey));
    }

    public function scopeMinRating(Builder $q, float $rating): Builder
    {
        return $q->where('rating_average', '>=', $rating);
    }
}

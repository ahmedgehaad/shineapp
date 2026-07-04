<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Service extends Model
{
    protected $fillable = [
        'service_category_id', 'name_ar', 'name_en', 'slug',
        'short_description', 'description', 'image_url', 'starting_price',
        'duration_min_minutes', 'duration_max_minutes',
        'is_home_available', 'is_salon_available', 'is_featured',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'starting_price' => 'decimal:2',
        'is_home_available' => 'boolean',
        'is_salon_available' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(ServiceOption::class)->orderBy('sort_order');
    }

    public function experts(): BelongsToMany
    {
        return $this->belongsToMany(Expert::class)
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

    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ExpertReview::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('services.is_active', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    public function scopeHomeAvailable(Builder $q): Builder
    {
        return $q->where('is_home_available', true);
    }

    public function getDurationLabelAttribute(): ?string
    {
        if (!$this->duration_min_minutes) return null;
        $min = $this->duration_min_minutes;
        $max = $this->duration_max_minutes;
        return $max ? "{$min}–{$max} دقيقة" : "{$min} دقيقة";
    }
}

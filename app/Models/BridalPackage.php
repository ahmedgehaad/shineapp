<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class BridalPackage extends Model
{
    protected $fillable = [
        'name_ar', 'name_en', 'slug', 'short_description', 'description',
        'image_url', 'starting_price', 'duration_minutes',
        'recommended_expert_level_id', 'includes_trial_session',
        'is_featured', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'starting_price' => 'decimal:2',
        'includes_trial_session' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(BridalPackageItem::class)->orderBy('sort_order');
    }

    public function recommendedLevel(): BelongsTo
    {
        return $this->belongsTo(ExpertLevel::class, 'recommended_expert_level_id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ExpertReview extends Model
{
    protected $fillable = [
        'expert_id', 'service_id', 'booking_id', 'user_id', 'customer_name',
        'rating', 'service_rating', 'punctuality_rating', 'cleanliness_rating', 'comment',
        'booking_reference', 'is_verified', 'is_active', 'reviewed_at',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'service_rating' => 'decimal:2',
        'punctuality_rating' => 'decimal:2',
        'cleanliness_rating' => 'decimal:2',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('expert_reviews.is_active', true);
    }

    public function scopeVerified(Builder $q): Builder
    {
        return $q->where('is_verified', true);
    }
}

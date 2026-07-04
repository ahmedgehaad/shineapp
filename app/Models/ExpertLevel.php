<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class ExpertLevel extends Model
{
    protected $fillable = [
        'key', 'name_ar', 'name_en', 'description', 'best_for',
        'min_completed_bookings', 'min_rating', 'badge_class',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_rating' => 'decimal:2',
    ];

    public function experts(): HasMany
    {
        return $this->hasMany(Expert::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}

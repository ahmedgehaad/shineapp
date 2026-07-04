<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ExpertAvailabilitySlot extends Model
{
    protected $fillable = [
        'expert_id', 'starts_at', 'ends_at', 'status', 'delivery_method',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function scopeAvailable(Builder $q): Builder
    {
        return $q->where('status', 'available')->where('starts_at', '>', now());
    }

    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->where('starts_at', '>', now())->orderBy('starts_at');
    }
}

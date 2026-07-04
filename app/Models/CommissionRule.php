<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionRule extends Model
{
    protected $fillable = [
        'expert_id',
        'expert_level_id',
        'type',
        'percentage_rate',
        'fixed_amount',
        'monthly_amount',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'percentage_rate' => 'decimal:2',
        'fixed_amount' => 'decimal:2',
        'monthly_amount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(ExpertLevel::class, 'expert_level_id');
    }
}

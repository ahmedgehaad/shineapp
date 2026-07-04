<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorPayout extends Model
{
    protected $fillable = ['expert_id', 'reference', 'period_from', 'period_to', 'gross_amount', 'commission_amount', 'adjustments_amount', 'net_amount', 'status', 'payment_method', 'paid_at', 'notes'];
    protected $casts = ['period_from' => 'date', 'period_to' => 'date', 'paid_at' => 'datetime'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
}

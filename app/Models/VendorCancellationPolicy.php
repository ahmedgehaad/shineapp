<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorCancellationPolicy extends Model
{
    protected $fillable = [
        'expert_id', 'free_cancel_hours', 'deposit_percent', 'late_cancel_fee',
        'no_show_fee', 'allow_reschedule', 'reschedule_hours', 'policy_text',
    ];

    protected $casts = ['allow_reschedule' => 'boolean'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorSocialLink extends Model
{
    protected $fillable = ['expert_id', 'platform', 'url', 'is_public', 'sort_order'];

    protected $casts = ['is_public' => 'boolean'];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }
}

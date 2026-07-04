<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorMessageTemplate extends Model
{
    protected $fillable = ['expert_id', 'key', 'channel', 'trigger', 'title', 'body', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorNote extends Model
{
    protected $fillable = ['expert_id', 'title', 'body', 'is_pinned'];
    protected $casts = ['is_pinned' => 'boolean'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
}

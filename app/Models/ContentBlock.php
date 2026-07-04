<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class ContentBlock extends Model
{
    protected $fillable = [
        'page_section_id', 'type', 'title', 'subtitle', 'body',
        'image_url', 'icon', 'cta_label', 'cta_url', 'meta',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
        'sort_order' => 'integer',
    ];

    public function pageSection(): BelongsTo
    {
        return $this->belongsTo(PageSection::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}

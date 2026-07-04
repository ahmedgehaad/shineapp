<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class FAQ extends Model
{
    protected $table = 'faqs';

    protected $fillable = [
        'page_key', 'category', 'question', 'answer', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeForPage(Builder $q, string $pageKey): Builder
    {
        return $q->where('page_key', $pageKey);
    }
}

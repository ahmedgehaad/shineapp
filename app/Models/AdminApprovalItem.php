<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminApprovalItem extends Model
{
    protected $fillable = ['expert_id', 'user_id', 'type', 'subject_type', 'subject_id', 'title', 'payload', 'status', 'reviewed_by', 'review_notes', 'reviewed_at'];
    protected $casts = ['payload' => 'array', 'reviewed_at' => 'datetime'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
}

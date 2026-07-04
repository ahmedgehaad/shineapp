<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorExpense extends Model
{
    protected $fillable = ['expert_id', 'title', 'category', 'amount', 'expense_date', 'notes'];
    protected $casts = ['amount' => 'decimal:2', 'expense_date' => 'date'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
}

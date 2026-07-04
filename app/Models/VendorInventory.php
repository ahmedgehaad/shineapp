<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class VendorInventory extends Model
{
    protected $table = 'vendor_inventory';
    protected $fillable = ['expert_id', 'name', 'category', 'quantity', 'low_stock_alert', 'unit_cost', 'expires_at', 'notes'];
    protected $casts = ['unit_cost' => 'decimal:2', 'expires_at' => 'date'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function movements(): HasMany { return $this->hasMany(VendorInventoryMovement::class); }
    public function serviceUsages(): HasMany { return $this->hasMany(VendorServiceInventoryUsage::class); }
    public function scopeLowStock(Builder $q): Builder { return $q->whereColumn('quantity', '<=', 'low_stock_alert'); }
}

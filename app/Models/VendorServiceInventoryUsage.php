<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorServiceInventoryUsage extends Model
{
    protected $fillable = ['expert_id', 'service_id', 'vendor_inventory_id', 'quantity_used', 'estimated_cost', 'auto_deduct'];
    protected $casts = ['auto_deduct' => 'boolean'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function inventory(): BelongsTo { return $this->belongsTo(VendorInventory::class, 'vendor_inventory_id'); }
}

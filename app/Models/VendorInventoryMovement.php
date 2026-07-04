<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorInventoryMovement extends Model
{
    protected $fillable = ['vendor_inventory_id', 'vendor_pos_sale_id', 'service_id', 'type', 'quantity', 'unit_cost', 'notes'];
    public function inventory(): BelongsTo { return $this->belongsTo(VendorInventory::class, 'vendor_inventory_id'); }
    public function sale(): BelongsTo { return $this->belongsTo(VendorPosSale::class, 'vendor_pos_sale_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
}

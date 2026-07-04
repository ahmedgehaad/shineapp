<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorPosSaleItem extends Model
{
    protected $fillable = [
        'vendor_pos_sale_id', 'service_id', 'vendor_inventory_id', 'vendor_staff_id',
        'type', 'name', 'quantity', 'unit_price', 'discount_amount', 'line_total',
        'unit_cost', 'staff_commission_amount',
    ];

    public function sale(): BelongsTo { return $this->belongsTo(VendorPosSale::class, 'vendor_pos_sale_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function inventory(): BelongsTo { return $this->belongsTo(VendorInventory::class, 'vendor_inventory_id'); }
    public function staff(): BelongsTo { return $this->belongsTo(VendorStaff::class, 'vendor_staff_id'); }
}

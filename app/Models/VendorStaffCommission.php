<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorStaffCommission extends Model
{
    protected $fillable = [
        'vendor_staff_id', 'vendor_pos_sale_item_id', 'booking_id', 'base_amount',
        'commission_rate', 'commission_amount', 'status', 'earned_on',
    ];
    protected $casts = ['earned_on' => 'date'];
    public function staff(): BelongsTo { return $this->belongsTo(VendorStaff::class, 'vendor_staff_id'); }
}

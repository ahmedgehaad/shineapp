<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorStaffShift extends Model
{
    protected $fillable = ['vendor_staff_id', 'shift_date', 'starts_at', 'ends_at', 'status', 'notes'];
    protected $casts = ['shift_date' => 'date'];
    public function staff(): BelongsTo { return $this->belongsTo(VendorStaff::class, 'vendor_staff_id'); }
}

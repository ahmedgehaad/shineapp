<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorStaffTimeOff extends Model
{
    protected $fillable = ['vendor_staff_id', 'starts_on', 'ends_on', 'reason', 'status'];
    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date'];
    public function staff(): BelongsTo { return $this->belongsTo(VendorStaff::class, 'vendor_staff_id'); }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorStaff extends Model
{
    protected $table = 'vendor_staff';

    protected $fillable = [
        'expert_id',
        'name',
        'role_title',
        'phone',
        'email',
        'bio',
        'specialties',
        'employment_type',
        'pay_type',
        'fixed_salary',
        'commission_rate',
        'is_active',
        'show_on_profile',
    ];

    protected $casts = [
        'specialties' => 'array',
        'fixed_salary' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'show_on_profile' => 'boolean',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(VendorStaffShift::class);
    }

    public function timeOffs(): HasMany
    {
        return $this->hasMany(VendorStaffTimeOff::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(VendorStaffCommission::class);
    }
}

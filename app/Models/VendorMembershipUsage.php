<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorMembershipUsage extends Model
{
    protected $fillable = [
        'expert_id',
        'vendor_client_membership_id',
        'booking_id',
        'vendor_appointment_id',
        'vendor_pos_sale_id',
        'sessions_used',
        'notes',
        'used_at',
    ];

    protected $casts = ['used_at' => 'datetime'];

    public function membership(): BelongsTo
    {
        return $this->belongsTo(VendorClientMembership::class, 'vendor_client_membership_id');
    }
}

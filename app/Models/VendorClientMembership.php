<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorClientMembership extends Model
{
    protected $fillable = [
        'expert_id', 'vendor_client_id', 'vendor_package_id', 'code', 'status',
        'sessions_total', 'sessions_used', 'starts_on', 'expires_on', 'paid_amount',
    ];

    protected $casts = ['starts_on' => 'date', 'expires_on' => 'date'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
    public function package(): BelongsTo { return $this->belongsTo(VendorPackage::class, 'vendor_package_id'); }
    public function usages() { return $this->hasMany(VendorMembershipUsage::class); }

    public function getRemainingSessionsAttribute(): int
    {
        return max(0, (int) $this->sessions_total - (int) $this->sessions_used);
    }
}

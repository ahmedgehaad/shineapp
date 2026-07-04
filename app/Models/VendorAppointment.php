<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class VendorAppointment extends Model
{
    protected $fillable = [
        'expert_id', 'vendor_client_id', 'vendor_staff_id', 'vendor_client_membership_id', 'client_name', 'client_phone',
        'service_name', 'starts_at', 'ends_at', 'price', 'status', 'notes', 'source',
    ];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'price' => 'decimal:2'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
    public function staff(): BelongsTo { return $this->belongsTo(VendorStaff::class, 'vendor_staff_id'); }
    public function membership(): BelongsTo { return $this->belongsTo(VendorClientMembership::class, 'vendor_client_membership_id'); }

    public function scopeUpcoming(Builder $q): Builder { return $q->where('starts_at', '>', now())->where('status', 'scheduled'); }
    public function scopeToday(Builder $q): Builder { return $q->whereDate('starts_at', today()); }
}

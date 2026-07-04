<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorWaitlistEntry extends Model
{
    protected $fillable = [
        'expert_id', 'service_id', 'vendor_client_id', 'customer_name', 'customer_phone',
        'preferred_date', 'preferred_from', 'preferred_to', 'status', 'priority',
        'notes', 'matched_at',
    ];
    protected $casts = ['preferred_date' => 'date', 'matched_at' => 'datetime'];
    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
}

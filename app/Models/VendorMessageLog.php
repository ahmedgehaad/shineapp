<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorMessageLog extends Model
{
    protected $fillable = [
        'expert_id', 'vendor_client_id', 'booking_id', 'channel', 'recipient',
        'trigger', 'body', 'status', 'scheduled_at', 'sent_at', 'error_message',
    ];

    protected $casts = ['scheduled_at' => 'datetime', 'sent_at' => 'datetime'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
}

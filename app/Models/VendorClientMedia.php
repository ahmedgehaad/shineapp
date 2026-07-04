<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorClientMedia extends Model
{
    protected $fillable = ['vendor_client_id', 'booking_id', 'type', 'title', 'image_url', 'notes'];

    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
}

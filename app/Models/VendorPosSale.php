<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorPosSale extends Model
{
    protected $fillable = [
        'expert_id', 'vendor_client_id', 'booking_id', 'vendor_appointment_id',
        'invoice_number', 'customer_name', 'customer_phone', 'subtotal',
        'discount_amount', 'tax_amount', 'total_amount', 'paid_amount',
        'refund_amount', 'refunded_at', 'refund_reason',
        'payment_method', 'secondary_payment_method', 'secondary_paid_amount',
        'payment_status', 'status', 'notes', 'sold_at',
    ];

    protected $casts = ['sold_at' => 'datetime', 'refunded_at' => 'datetime'];

    public function expert(): BelongsTo { return $this->belongsTo(Expert::class); }
    public function client(): BelongsTo { return $this->belongsTo(VendorClient::class, 'vendor_client_id'); }
    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function appointment(): BelongsTo { return $this->belongsTo(VendorAppointment::class, 'vendor_appointment_id'); }
    public function items(): HasMany { return $this->hasMany(VendorPosSaleItem::class); }
}

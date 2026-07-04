<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Booking extends Model
{
    protected $fillable = [
        'booking_reference', 'user_id', 'expert_id', 'service_id',
        'service_option_id', 'expert_availability_slot_id',
        'vendor_staff_id', 'vendor_client_membership_id',
        'customer_name', 'customer_phone', 'customer_email',
        'appointment_starts_at', 'appointment_ends_at',
        'delivery_method', 'location_id', 'address_line', 'notes',
        'service_price', 'home_visit_fee', 'discount_amount', 'deposit_percent', 'total_amount',
        'payment_method', 'payment_status', 'deposit_receipt_path',
        'deposit_transfer_reference', 'payment_reviewed_by', 'payment_reviewed_at',
        'payment_rejection_reason', 'status', 'cancellation_reason', 'cancelled_at',
    ];

    protected $casts = [
        'appointment_starts_at' => 'datetime',
        'appointment_ends_at' => 'datetime',
        'service_price' => 'decimal:2',
        'home_visit_fee' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'deposit_percent' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_reviewed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function serviceOption(): BelongsTo
    {
        return $this->belongsTo(ServiceOption::class);
    }

    public function availabilitySlot(): BelongsTo
    {
        return $this->belongsTo(ExpertAvailabilitySlot::class, 'expert_availability_slot_id');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function paymentReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_reviewed_by');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(VendorStaff::class, 'vendor_staff_id');
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(VendorClientMembership::class, 'vendor_client_membership_id');
    }

    public function review()
    {
        return $this->hasOne(ExpertReview::class);
    }

    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->whereIn('status', ['pending_confirmation', 'confirmed'])
            ->where('appointment_starts_at', '>', now());
    }

    public function scopeCompleted(Builder $q): Builder
    {
        return $q->where('status', 'completed');
    }

    public function scopeCancelled(Builder $q): Builder
    {
        return $q->where('status', 'cancelled');
    }

    public function getDepositAmountAttribute(): float
    {
        return round($this->total_amount * (((float) $this->deposit_percent ?: 20) / 100), 2);
    }

    public function getRemainingAmountAttribute(): float
    {
        return round($this->total_amount - $this->deposit_amount, 2);
    }
}

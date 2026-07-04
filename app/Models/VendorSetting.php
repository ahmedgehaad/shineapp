<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorSetting extends Model
{
    protected $fillable = [
        'expert_id',
        'salon_name',
        'legal_business_name',
        'public_phone',
        'whatsapp_number',
        'business_email',
        'address_line',
        'governorate',
        'city',
        'area',
        'location_id',
        'working_hours',
        'booking_policy',
        'cancellation_policy',
        'default_service_duration',
        'booking_buffer_minutes',
        'booking_channels',
        'max_advance_booking_days',
        'min_notice_hours',
        'require_deposit',
        'default_deposit_percent',
        'allow_online_payment',
        'allow_cash_payment',
        'tax_percent',
        'receipt_prefix',
        'auto_deduct_inventory',
        'low_stock_notifications',
        'auto_confirm_bookings',
        'send_booking_reminders',
        'send_follow_up_messages',
        'send_review_requests',
        'reminder_hours_before',
        'accepts_home_visits',
        'accepts_salon_visits',
        'show_staff_on_profile',
        'show_prices_on_profile',
        'show_social_links_on_profile',
        'show_reviews_on_profile',
        'show_portfolio_on_profile',
        'public_profile_note',
    ];

    protected $casts = [
        'working_hours' => 'array',
        'booking_channels' => 'array',
        'require_deposit' => 'boolean',
        'allow_online_payment' => 'boolean',
        'allow_cash_payment' => 'boolean',
        'auto_deduct_inventory' => 'boolean',
        'low_stock_notifications' => 'boolean',
        'auto_confirm_bookings' => 'boolean',
        'send_booking_reminders' => 'boolean',
        'send_follow_up_messages' => 'boolean',
        'send_review_requests' => 'boolean',
        'accepts_home_visits' => 'boolean',
        'accepts_salon_visits' => 'boolean',
        'show_staff_on_profile' => 'boolean',
        'show_prices_on_profile' => 'boolean',
        'show_social_links_on_profile' => 'boolean',
        'show_reviews_on_profile' => 'boolean',
        'show_portfolio_on_profile' => 'boolean',
        'default_deposit_percent' => 'decimal:2',
        'tax_percent' => 'decimal:2',
    ];

    public function expert(): BelongsTo
    {
        return $this->belongsTo(Expert::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }
}

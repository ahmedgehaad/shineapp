<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->string('legal_business_name')->nullable()->after('salon_name');
            $table->string('business_email')->nullable()->after('whatsapp_number');
            $table->string('address_line')->nullable()->after('business_email');
            $table->string('city')->nullable()->after('address_line');
            $table->string('area')->nullable()->after('city');
            $table->json('working_hours')->nullable()->after('area');
            $table->json('booking_channels')->nullable()->after('booking_buffer_minutes');
            $table->unsignedInteger('max_advance_booking_days')->default(45)->after('booking_channels');
            $table->unsignedInteger('min_notice_hours')->default(4)->after('max_advance_booking_days');
            $table->boolean('require_deposit')->default(false)->after('min_notice_hours');
            $table->decimal('default_deposit_percent', 5, 2)->default(0)->after('require_deposit');
            $table->boolean('allow_online_payment')->default(false)->after('default_deposit_percent');
            $table->boolean('allow_cash_payment')->default(true)->after('allow_online_payment');
            $table->decimal('tax_percent', 5, 2)->default(0)->after('allow_cash_payment');
            $table->string('receipt_prefix')->default('INV')->after('tax_percent');
            $table->boolean('auto_deduct_inventory')->default(true)->after('receipt_prefix');
            $table->boolean('low_stock_notifications')->default(true)->after('auto_deduct_inventory');
            $table->boolean('auto_confirm_bookings')->default(false)->after('low_stock_notifications');
            $table->boolean('send_booking_reminders')->default(true)->after('auto_confirm_bookings');
            $table->boolean('send_follow_up_messages')->default(true)->after('send_booking_reminders');
            $table->boolean('send_review_requests')->default(true)->after('send_follow_up_messages');
            $table->unsignedInteger('reminder_hours_before')->default(24)->after('send_review_requests');
            $table->boolean('show_prices_on_profile')->default(true)->after('show_staff_on_profile');
            $table->boolean('show_social_links_on_profile')->default(true)->after('show_prices_on_profile');
            $table->boolean('show_reviews_on_profile')->default(true)->after('show_social_links_on_profile');
            $table->boolean('show_portfolio_on_profile')->default(true)->after('show_reviews_on_profile');
            $table->text('public_profile_note')->nullable()->after('show_portfolio_on_profile');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->dropColumn([
                'legal_business_name',
                'business_email',
                'address_line',
                'city',
                'area',
                'working_hours',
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
                'show_prices_on_profile',
                'show_social_links_on_profile',
                'show_reviews_on_profile',
                'show_portfolio_on_profile',
                'public_profile_note',
            ]);
        });
    }
};

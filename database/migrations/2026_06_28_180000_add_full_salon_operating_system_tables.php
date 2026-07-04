<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_pos_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number')->unique();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->string('payment_method')->default('cash');
            $table->string('payment_status')->default('paid');
            $table->string('status')->default('completed');
            $table->text('notes')->nullable();
            $table->timestamp('sold_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_pos_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_pos_sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_inventory_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_staff_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->string('name');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('line_total', 10, 2)->default(0);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('staff_commission_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('vendor_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('type')->default('package');
            $table->text('description')->nullable();
            $table->unsignedInteger('session_count')->nullable();
            $table->unsignedInteger('validity_days')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('deposit_amount', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_package_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();
        });

        Schema::create('vendor_client_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_package_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();
            $table->string('status')->default('active');
            $table->unsignedInteger('sessions_total')->default(0);
            $table->unsignedInteger('sessions_used')->default(0);
            $table->date('starts_on')->nullable();
            $table->date('expires_on')->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('vendor_cancellation_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('free_cancel_hours')->default(24);
            $table->decimal('deposit_percent', 5, 2)->default(20);
            $table->decimal('late_cancel_fee', 10, 2)->default(0);
            $table->decimal('no_show_fee', 10, 2)->default(0);
            $table->boolean('allow_reschedule')->default(true);
            $table->unsignedInteger('reschedule_hours')->default(12);
            $table->text('policy_text')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_client_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_client_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('allergies')->nullable();
            $table->text('preferences')->nullable();
            $table->text('skin_hair_notes')->nullable();
            $table->date('birthday')->nullable();
            $table->string('source')->nullable();
            $table->decimal('lifetime_value', 10, 2)->default(0);
            $table->timestamp('last_visit_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_client_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->default('before');
            $table->string('title')->nullable();
            $table->string('image_url');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_message_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('key');
            $table->string('channel')->default('whatsapp');
            $table->string('trigger');
            $table->string('title');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_message_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_client_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel');
            $table->string('recipient');
            $table->string('trigger')->nullable();
            $table->text('body');
            $table->string('status')->default('queued');
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_staff_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_staff_id')->constrained()->cascadeOnDelete();
            $table->date('shift_date');
            $table->time('starts_at')->nullable();
            $table->time('ends_at')->nullable();
            $table->string('status')->default('scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_staff_time_offs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_staff_id')->constrained()->cascadeOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('reason')->nullable();
            $table->string('status')->default('approved');
            $table->timestamps();
        });

        Schema::create('vendor_staff_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_staff_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_pos_sale_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('base_amount', 10, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->date('earned_on')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_service_inventory_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_inventory_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity_used', 10, 2)->default(1);
            $table->decimal('estimated_cost', 10, 2)->default(0);
            $table->boolean('auto_deduct')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_inventory_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_pos_sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_waitlist_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->date('preferred_date')->nullable();
            $table->time('preferred_from')->nullable();
            $table->time('preferred_to')->nullable();
            $table->string('status')->default('waiting');
            $table->unsignedInteger('priority')->default(3);
            $table->text('notes')->nullable();
            $table->timestamp('matched_at')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_approval_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('title');
            $table->json('payload')->nullable();
            $table->string('status')->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique();
            $table->date('period_from');
            $table->date('period_to');
            $table->decimal('gross_amount', 10, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->decimal('adjustments_amount', 10, 2)->default(0);
            $table->decimal('net_amount', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->string('payment_method')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opened_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type')->default('complaint');
            $table->string('status')->default('open');
            $table->text('customer_message')->nullable();
            $table->text('vendor_response')->nullable();
            $table->text('admin_decision')->nullable();
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->json('before')->nullable();
            $table->json('after')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->string('permission');
            $table->boolean('allowed')->default(true);
            $table->timestamps();
            $table->unique(['role', 'permission']);
        });
    }

    public function down(): void
    {
        foreach ([
            'role_permissions',
            'admin_audit_logs',
            'booking_disputes',
            'vendor_payouts',
            'admin_approval_items',
            'vendor_waitlist_entries',
            'vendor_inventory_movements',
            'vendor_service_inventory_usages',
            'vendor_staff_commissions',
            'vendor_staff_time_offs',
            'vendor_staff_shifts',
            'vendor_message_logs',
            'vendor_message_templates',
            'vendor_client_media',
            'vendor_client_profiles',
            'vendor_cancellation_policies',
            'vendor_client_memberships',
            'vendor_package_services',
            'vendor_packages',
            'vendor_pos_sale_items',
            'vendor_pos_sales',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};

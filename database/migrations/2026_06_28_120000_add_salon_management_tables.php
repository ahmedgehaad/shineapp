<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('salon_name')->nullable();
            $table->string('public_phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('booking_policy')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->unsignedInteger('default_service_duration')->default(90);
            $table->unsignedInteger('booking_buffer_minutes')->default(15);
            $table->boolean('accepts_home_visits')->default(true);
            $table->boolean('accepts_salon_visits')->default(true);
            $table->boolean('show_staff_on_profile')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_social_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('platform');
            $table->string('url');
            $table->boolean('is_public')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('vendor_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('role_title');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('bio')->nullable();
            $table->json('specialties')->nullable();
            $table->enum('employment_type', ['full_time', 'part_time', 'freelance'])->default('full_time');
            $table->enum('pay_type', ['fixed', 'commission', 'mixed'])->default('fixed');
            $table->decimal('fixed_salary', 10, 2)->nullable();
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('show_on_profile')->default(true);
            $table->timestamps();
        });

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('expert_level_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['percentage', 'fixed_per_booking', 'monthly_fixed', 'mixed'])->default('percentage');
            $table->decimal('percentage_rate', 5, 2)->nullable();
            $table->decimal('fixed_amount', 10, 2)->nullable();
            $table->decimal('monthly_amount', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_rules');
        Schema::dropIfExists('app_settings');
        Schema::dropIfExists('vendor_staff');
        Schema::dropIfExists('vendor_social_links');
        Schema::dropIfExists('vendor_settings');
    }
};

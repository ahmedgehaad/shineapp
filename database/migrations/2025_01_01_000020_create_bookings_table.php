<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('booking_reference')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('expert_id')->constrained();
            $t->foreignId('service_id')->constrained();
            $t->foreignId('service_option_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('expert_availability_slot_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_name');
            $t->string('customer_phone');
            $t->string('customer_email')->nullable();
            $t->dateTime('appointment_starts_at');
            $t->dateTime('appointment_ends_at')->nullable();
            $t->enum('delivery_method', ['home', 'salon']);
            $t->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $t->text('address_line')->nullable();
            $t->text('notes')->nullable();
            $t->decimal('service_price', 10, 2);
            $t->decimal('home_visit_fee', 10, 2)->default(0);
            $t->decimal('discount_amount', 10, 2)->default(0);
            $t->decimal('total_amount', 10, 2);
            $t->enum('payment_method', ['cash', 'card', 'wallet']);
            $t->enum('payment_status', ['unpaid', 'pending', 'paid'])->default('unpaid');
            $t->enum('status', ['pending_confirmation', 'confirmed', 'cancelled', 'completed'])->default('pending_confirmation');
            $t->text('cancellation_reason')->nullable();
            $t->timestamps();

            $t->index(['user_id', 'status']);
            $t->index('appointment_starts_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

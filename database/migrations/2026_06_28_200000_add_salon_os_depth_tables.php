<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->string('type')->index();
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('priority')->default('normal')->index();
            $table->string('action_url')->nullable();
            $table->timestamp('read_at')->nullable()->index();
            $table->json('data')->nullable();
            $table->timestamps();
        });

        Schema::create('vendor_membership_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_client_membership_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_pos_sale_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('sessions_used')->default(1);
            $table->text('notes')->nullable();
            $table->timestamp('used_at')->useCurrent();
            $table->timestamps();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('vendor_staff_id')->nullable()->after('expert_availability_slot_id')->constrained('vendor_staff')->nullOnDelete();
            $table->foreignId('vendor_client_membership_id')->nullable()->after('vendor_staff_id')->constrained()->nullOnDelete();
        });

        Schema::table('vendor_appointments', function (Blueprint $table) {
            $table->foreignId('vendor_staff_id')->nullable()->after('vendor_client_id')->constrained('vendor_staff')->nullOnDelete();
            $table->foreignId('vendor_client_membership_id')->nullable()->after('vendor_staff_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('vendor_appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('vendor_client_membership_id');
            $table->dropConstrainedForeignId('vendor_staff_id');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('vendor_client_membership_id');
            $table->dropConstrainedForeignId('vendor_staff_id');
        });

        Schema::dropIfExists('vendor_membership_usages');
        Schema::dropIfExists('vendor_notifications');
    }
};

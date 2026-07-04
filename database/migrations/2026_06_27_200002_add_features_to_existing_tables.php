<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable()->after('email');
            $t->string('referral_code')->nullable()->unique()->after('phone');
            $t->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
        });

        Schema::table('bookings', function (Blueprint $t) {
            $t->timestamp('cancelled_at')->nullable()->after('cancellation_reason');
        });

        Schema::table('expert_reviews', function (Blueprint $t) {
            $t->foreignId('booking_id')->nullable()->after('booking_reference')->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->after('booking_id')->constrained()->nullOnDelete();
        });

        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type');
            $t->string('title');
            $t->text('body')->nullable();
            $t->string('action_url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });

        Schema::create('recently_viewed_experts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('session_id')->nullable()->index();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->timestamp('viewed_at')->useCurrent();
            $t->index(['user_id', 'viewed_at']);
            $t->index(['session_id', 'viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recently_viewed_experts');
        Schema::dropIfExists('notifications');
        Schema::table('expert_reviews', function (Blueprint $t) {
            $t->dropColumn(['booking_id', 'user_id']);
        });
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropColumn('cancelled_at');
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['phone', 'referral_code', 'referred_by']);
        });
    }
};

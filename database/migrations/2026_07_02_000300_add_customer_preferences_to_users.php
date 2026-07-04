<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('preferred_locations')->nullable()->after('phone');
            $table->json('preferred_services')->nullable()->after('preferred_locations');
            $table->boolean('booking_reminders_enabled')->default(true)->after('preferred_services');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['preferred_locations', 'preferred_services', 'booking_reminders_enabled']);
        });
    }
};

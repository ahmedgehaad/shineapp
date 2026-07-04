<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expert_service', function (Blueprint $table) {
            $table->decimal('actual_cost', 10, 2)->default(0)->after('home_price');
            $table->text('cancellation_policy')->nullable()->after('included_items');
        });

        Schema::create('expert_service_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_staff_id')->constrained('vendor_staff')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['expert_id', 'service_id', 'vendor_staff_id'], 'expert_service_staff_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_service_staff');

        Schema::table('expert_service', function (Blueprint $table) {
            $table->dropColumn(['actual_cost', 'cancellation_policy']);
        });
    }
};

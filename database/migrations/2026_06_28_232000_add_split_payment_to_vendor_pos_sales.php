<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_pos_sales', function (Blueprint $table) {
            $table->string('secondary_payment_method')->nullable()->after('payment_method');
            $table->decimal('secondary_paid_amount', 10, 2)->default(0)->after('secondary_payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('vendor_pos_sales', function (Blueprint $table) {
            $table->dropColumn(['secondary_payment_method', 'secondary_paid_amount']);
        });
    }
};

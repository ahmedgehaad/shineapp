<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('deposit_receipt_path')->nullable()->after('payment_status');
            $table->string('deposit_transfer_reference')->nullable()->after('deposit_receipt_path');
            $table->foreignId('payment_reviewed_by')->nullable()->after('deposit_transfer_reference')->constrained('users')->nullOnDelete();
            $table->timestamp('payment_reviewed_at')->nullable()->after('payment_reviewed_by');
            $table->text('payment_rejection_reason')->nullable()->after('payment_reviewed_at');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payment_reviewed_by');
            $table->dropColumn([
                'deposit_receipt_path',
                'deposit_transfer_reference',
                'payment_reviewed_at',
                'payment_rejection_reason',
            ]);
        });
    }
};

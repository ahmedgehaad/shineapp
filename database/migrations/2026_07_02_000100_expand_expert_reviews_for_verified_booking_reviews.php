<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('expert_reviews', 'booking_id')) {
            Schema::table('expert_reviews', function (Blueprint $table) {
                $table->foreignId('booking_id')->nullable()->after('service_id')->constrained()->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('expert_reviews', 'user_id')) {
            Schema::table('expert_reviews', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('booking_id')->constrained()->nullOnDelete();
            });
        }

        Schema::table('expert_reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('expert_reviews', 'service_rating')) {
                $table->decimal('service_rating', 3, 2)->nullable()->after('rating');
            }
            if (! Schema::hasColumn('expert_reviews', 'punctuality_rating')) {
                $table->decimal('punctuality_rating', 3, 2)->nullable()->after('service_rating');
            }
            if (! Schema::hasColumn('expert_reviews', 'cleanliness_rating')) {
                $table->decimal('cleanliness_rating', 3, 2)->nullable()->after('punctuality_rating');
            }
        });
    }

    public function down(): void
    {
        Schema::table('expert_reviews', function (Blueprint $table) {
            foreach (['service_rating', 'punctuality_rating', 'cleanliness_rating'] as $column) {
                if (Schema::hasColumn('expert_reviews', $column)) {
                    $table->dropColumn($column);
                }
            }
            if (Schema::hasColumn('expert_reviews', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('expert_reviews', 'booking_id')) {
                $table->dropConstrainedForeignId('booking_id');
            }
        });
    }
};

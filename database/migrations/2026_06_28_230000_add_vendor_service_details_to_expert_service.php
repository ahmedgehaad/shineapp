<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expert_service', function (Blueprint $table) {
            $table->string('custom_name')->nullable()->after('duration_minutes');
            $table->text('custom_description')->nullable()->after('custom_name');
            $table->string('image_path')->nullable()->after('custom_description');
            $table->decimal('home_price', 10, 2)->nullable()->after('price');
            $table->unsignedInteger('prep_minutes')->default(0)->after('duration_minutes');
            $table->unsignedInteger('cleanup_minutes')->default(0)->after('prep_minutes');
            $table->unsignedInteger('deposit_percent')->default(0)->after('cleanup_minutes');
            $table->unsignedInteger('sort_order')->default(0)->after('deposit_percent');
            $table->text('before_care_notes')->nullable()->after('image_path');
            $table->text('after_care_notes')->nullable()->after('before_care_notes');
            $table->text('included_items')->nullable()->after('after_care_notes');
        });
    }

    public function down(): void
    {
        Schema::table('expert_service', function (Blueprint $table) {
            $table->dropColumn([
                'custom_name',
                'custom_description',
                'image_path',
                'home_price',
                'prep_minutes',
                'cleanup_minutes',
                'deposit_percent',
                'sort_order',
                'before_care_notes',
                'after_care_notes',
                'included_items',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_levels', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->string('name_ar');
            $t->string('name_en');
            $t->text('description')->nullable();
            $t->text('best_for')->nullable();
            $t->unsignedInteger('min_completed_bookings')->nullable();
            $t->decimal('min_rating', 3, 2)->nullable();
            $t->string('badge_class');
            $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_levels');
    }
};

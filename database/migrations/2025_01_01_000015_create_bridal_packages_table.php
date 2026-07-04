<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bridal_packages', function (Blueprint $t) {
            $t->id();
            $t->string('name_ar');
            $t->string('name_en')->nullable();
            $t->string('slug')->unique();
            $t->text('short_description')->nullable();
            $t->text('description')->nullable();
            $t->text('image_url')->nullable();
            $t->decimal('starting_price', 10, 2);
            $t->unsignedInteger('duration_minutes')->nullable();
            $t->foreignId('recommended_expert_level_id')->nullable()->constrained('expert_levels')->nullOnDelete();
            $t->boolean('includes_trial_session')->default(false);
            $t->boolean('is_featured')->default(false);
            $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bridal_packages');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('service_category_id')->constrained()->cascadeOnDelete();
            $t->string('name_ar');
            $t->string('name_en')->nullable();
            $t->string('slug')->unique();
            $t->text('short_description')->nullable();
            $t->text('description')->nullable();
            $t->text('image_url')->nullable();
            $t->decimal('starting_price', 10, 2);
            $t->unsignedInteger('duration_min_minutes')->nullable();
            $t->unsignedInteger('duration_max_minutes')->nullable();
            $t->boolean('is_home_available')->default(true);
            $t->boolean('is_salon_available')->default(true);
            $t->boolean('is_featured')->default(false)->index();
            $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

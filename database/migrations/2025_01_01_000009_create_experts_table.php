<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_level_id')->constrained();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('headline')->nullable();
            $t->text('bio')->nullable();
            $t->text('profile_image_url')->nullable();
            $t->text('cover_image_url')->nullable();
            $t->decimal('rating_average', 3, 2)->default(0);
            $t->unsignedInteger('reviews_count')->default(0);
            $t->unsignedInteger('completed_bookings_count')->default(0);
            $t->decimal('cancellation_rate', 5, 2)->nullable();
            $t->decimal('response_rate', 5, 2)->nullable();
            $t->decimal('starting_price', 10, 2)->default(0);
            $t->boolean('is_home_available')->default(true);
            $t->boolean('is_salon_available')->default(true);
            $t->boolean('is_featured')->default(false)->index();
            $t->boolean('is_active')->default(true)->index();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('experts');
    }
};

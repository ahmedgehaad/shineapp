<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_service', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->decimal('price', 10, 2);
            $t->unsignedInteger('duration_minutes');
            $t->boolean('is_home_available')->default(true);
            $t->boolean('is_salon_available')->default(true);
            $t->boolean('is_active')->default(true);
            $t->timestamps();

            $t->unique(['expert_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_service');
    }
};

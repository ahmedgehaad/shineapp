<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_availability_slots', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->dateTime('starts_at');
            $t->dateTime('ends_at');
            $t->enum('status', ['available', 'reserved', 'blocked'])->default('available');
            $t->enum('delivery_method', ['home', 'salon', 'both'])->default('both');
            $t->timestamps();

            $t->index(['expert_id', 'starts_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_availability_slots');
    }
};

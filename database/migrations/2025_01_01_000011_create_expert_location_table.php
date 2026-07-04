<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_location', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->foreignId('location_id')->constrained()->cascadeOnDelete();
            $t->timestamps();

            $t->unique(['expert_id', 'location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_location');
    }
};

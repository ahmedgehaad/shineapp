<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_favorite_experts', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->primary(['user_id', 'expert_id']);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_favorite_experts');
    }
};

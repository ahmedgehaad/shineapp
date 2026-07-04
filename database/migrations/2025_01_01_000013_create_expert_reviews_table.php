<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_name');
            $t->decimal('rating', 3, 2);
            $t->text('comment');
            $t->string('booking_reference')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->boolean('is_active')->default(true);
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_reviews');
    }
};

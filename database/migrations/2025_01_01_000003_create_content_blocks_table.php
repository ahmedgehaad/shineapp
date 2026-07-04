<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_blocks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('page_section_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type')->index();
            $t->string('title');
            $t->string('subtitle')->nullable();
            $t->text('body')->nullable();
            $t->text('image_url')->nullable();
            $t->string('icon')->nullable();
            $t->string('cta_label')->nullable();
            $t->string('cta_url')->nullable();
            $t->json('meta')->nullable();
            $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_blocks');
    }
};

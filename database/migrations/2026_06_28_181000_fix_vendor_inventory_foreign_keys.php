<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('vendor_inventory_movements');
        Schema::dropIfExists('vendor_service_inventory_usages');
        Schema::dropIfExists('vendor_pos_sale_items');

        Schema::create('vendor_pos_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_pos_sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_inventory_id')->nullable()->constrained('vendor_inventory')->nullOnDelete();
            $table->foreignId('vendor_staff_id')->nullable()->constrained('vendor_staff')->nullOnDelete();
            $table->string('type');
            $table->string('name');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('line_total', 10, 2)->default(0);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('staff_commission_amount', 10, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('vendor_service_inventory_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_inventory_id')->constrained('vendor_inventory')->cascadeOnDelete();
            $table->decimal('quantity_used', 10, 2)->default(1);
            $table->decimal('estimated_cost', 10, 2)->default(0);
            $table->boolean('auto_deduct')->default(true);
            $table->timestamps();
        });

        Schema::create('vendor_inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_inventory_id')->constrained('vendor_inventory')->cascadeOnDelete();
            $table->foreignId('vendor_pos_sale_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_inventory_movements');
        Schema::dropIfExists('vendor_service_inventory_usages');
        Schema::dropIfExists('vendor_pos_sale_items');
    }
};

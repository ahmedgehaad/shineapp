<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Link experts to user accounts
        Schema::table('experts', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        // Add role to users
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['customer', 'expert', 'admin'])->default('customer')->after('phone');
        });

        // CRM، vendor's own client list
        Schema::create('vendor_clients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->text('notes')->nullable();
            $t->string('source')->default('manual'); // manual, shine, walk_in
            $t->integer('total_visits')->default(0);
            $t->decimal('total_spent', 10, 2)->default(0);
            $t->date('last_visit_at')->nullable();
            $t->timestamps();
        });

        // Walk-in / internal appointments (not Shine bookings)
        Schema::create('vendor_appointments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vendor_client_id')->nullable()->constrained()->nullOnDelete();
            $t->string('client_name');
            $t->string('client_phone')->nullable();
            $t->string('service_name');
            $t->dateTime('starts_at');
            $t->dateTime('ends_at')->nullable();
            $t->decimal('price', 10, 2)->default(0);
            $t->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $t->text('notes')->nullable();
            $t->string('source')->default('walk_in'); // walk_in, phone, instagram, referral
            $t->timestamps();
        });

        // Expenses tracking
        Schema::create('vendor_expenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('category'); // supplies, rent, transport, marketing, other
            $t->decimal('amount', 10, 2);
            $t->date('expense_date');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        // Inventory / products tracking
        Schema::create('vendor_inventory', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('category')->nullable(); // makeup, hair, nails, skincare, tools
            $t->integer('quantity')->default(0);
            $t->integer('low_stock_alert')->default(5);
            $t->decimal('unit_cost', 10, 2)->nullable();
            $t->date('expires_at')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        // Daily notes / journal
        Schema::create('vendor_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('expert_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('body')->nullable();
            $t->boolean('is_pinned')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_notes');
        Schema::dropIfExists('vendor_inventory');
        Schema::dropIfExists('vendor_expenses');
        Schema::dropIfExists('vendor_appointments');
        Schema::dropIfExists('vendor_clients');
        Schema::table('users', fn ($t) => $t->dropColumn('role'));
        Schema::table('experts', fn ($t) => $t->dropColumn('user_id'));
    }
};

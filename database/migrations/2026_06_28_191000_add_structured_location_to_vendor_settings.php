<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            $table->string('governorate')->default('القاهرة')->after('slug');
        });

        DB::table('locations')->update(['governorate' => DB::raw('city')]);

        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->string('governorate')->nullable()->after('address_line');
            $table->foreignId('location_id')->nullable()->after('area')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('vendor_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
            $table->dropColumn('governorate');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('governorate');
        });
    }
};

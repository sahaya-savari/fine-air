<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * status = 0  →  Active  (visible on frontend)
     * status = 1  →  Deleted (hidden from frontend, row kept in database)
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Add new status column: 0 = visible, 1 = soft-deleted
            $table->tinyInteger('status')->default(0)->after('is_active')
                  ->comment('0 = active/visible, 1 = soft-deleted/hidden');
        });

        // Migrate existing data: is_active=true(1) → status=0 (visible), is_active=false(0) → status=1 (hidden)
        \DB::table('products')->update([
            'status' => \DB::raw('IF(is_active = 1, 0, 1)')
        ]);

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('status');
        });

        \DB::table('products')->update([
            'is_active' => \DB::raw('IF(status = 0, 1, 0)')
        ]);

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'PASSWORD')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('PASSWORD');
            });
        }

        if (Schema::hasTable('inventory')) {
            DB::table('inventory')
                ->where('stock', '<', 0)
                ->update([
                    'stock' => 20,
                    'stock_status' => 'In Stock',
                    'last_updated' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'PASSWORD')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('PASSWORD')->nullable()->after('password_hashed');
            });
        }
    }
};

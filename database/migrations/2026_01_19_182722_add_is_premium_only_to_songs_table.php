<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            // Kita gunakan cover_path agar sinkron dengan error SQL sebelumnya
            // Dan is_premium_only untuk fitur gembok lagu
            if (!Schema::hasColumn('songs', 'is_premium_only')) {
                $table->boolean('is_premium_only')->default(0)->after('file_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn('is_premium_only');
        });
    }
};
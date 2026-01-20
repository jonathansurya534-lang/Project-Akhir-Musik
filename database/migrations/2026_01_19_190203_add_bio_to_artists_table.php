<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek dulu apakah kolom 'bio' sudah ada sebelum menambahkannya
        if (!Schema::hasColumn('artists', 'bio')) {
            Schema::table('artists', function (Blueprint $table) {
                $table->text('bio')->nullable()->after('name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            // Hapus kolom bio jika melakukan rollback
            if (Schema::hasColumn('artists', 'bio')) {
                $table->dropColumn('bio');
            }
        });
    }
};
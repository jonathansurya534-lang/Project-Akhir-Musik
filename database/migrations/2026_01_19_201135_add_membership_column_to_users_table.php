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
        // Cek dulu apakah kolom 'membership' sudah ada di tabel users
        if (!Schema::hasColumn('users', 'membership')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('membership')->default('free')->after('email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hanya hapus jika kolom memang ada
            if (Schema::hasColumn('users', 'membership')) {
                $table->dropColumn('membership');
            }
        });
    }
};
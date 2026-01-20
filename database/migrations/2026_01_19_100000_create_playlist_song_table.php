<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playlist_song', function (Blueprint $blueprint) {
            $blueprint->id();
            // Menghubungkan ke tabel playlists
            $blueprint->foreignId('playlist_id')->constrained()->onDelete('cascade');
            // Menghubungkan ke tabel songs
            $blueprint->foreignId('song_id')->constrained()->onDelete('cascade');
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playlist_song');
    }
};
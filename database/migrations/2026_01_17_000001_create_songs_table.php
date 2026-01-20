<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('songs', function (Blueprint $table) {
            $table->id();
            // foreignId ke artis (Wajib ada)
            $table->foreignId('artist_id')->constrained()->onDelete('cascade');
            // foreignId ke album (Dibuat nullable agar tidak error jika lagu tanpa album)
            $table->foreignId('album_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->string('title');
            $table->string('file_path');  // Untuk file MP3
            $table->string('cover_path')->nullable(); // Untuk gambar cover
            $table->integer('duration')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('songs');
    }
};
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Playlist extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model.
     * Secara default Laravel akan menganggap 'playlists'.
     */
    protected $table = 'playlists';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'cover_path',
    ];

    /**
     * Relasi ke User (Satu playlist dimiliki oleh satu user).
     * * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Songs (Satu playlist bisa berisi banyak lagu).
     * Menggunakan belongsToMany karena ini adalah relasi Many-to-Many.
     * * @return BelongsToMany
     */
    public function songs(): BelongsToMany
    {
        // Menentukan nama tabel jembatan secara eksplisit agar aman
        return $this->belongsToMany(Song::class, 'playlist_song')
                    ->withTimestamps(); // Mencatat kapan lagu ditambahkan ke playlist
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    // Pastikan semua kolom yang ingin disimpan ada di sini
    protected $fillable = [
        'name', 
        'bio', 
        'photo_path' // Tambahkan ini agar suatu saat simpan foto tidak error
    ];

    /**
     * Relasi ke Album: Satu Artis bisa memiliki banyak Album.
     */
    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    /**
     * Relasi ke Lagu: Satu Artis bisa memiliki banyak Lagu.
     */
    public function songs()
    {
        return $this->hasMany(Song::class);
    }
}
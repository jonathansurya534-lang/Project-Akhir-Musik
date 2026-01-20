<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'title',
        'cover_path',
        'release_year',
    ];

    /**
     * Relasi ke Model Artist
     * Satu album dimiliki oleh satu artis.
     */
    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    /**
     * Relasi ke Model Song
     * Satu album bisa memiliki banyak lagu.
     */
    public function songs()
    {
        return $this->hasMany(Song::class);
    }
}
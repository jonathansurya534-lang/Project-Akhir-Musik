<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'song_id',
        'is_liked',
        'comment'
    ];

    /**
     * Mengonversi tipe data dari database secara otomatis.
     * Sangat penting agar is_liked dibaca sebagai true/false di JavaScript.
     */
    protected $casts = [
        'is_liked' => 'boolean',
    ];

    /**
     * Relasi ke User
     * Mengetahui siapa yang melakukan interaksi.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Song
     * Mengetahui lagu mana yang diberi interaksi.
     */
    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}
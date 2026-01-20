<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'song_id', 'content'];

    // Relasi ke User (Sudah ada biasanya)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // TAMBAHKAN INI: Relasi ke Song
    public function song()
    {
        return $this->belongsTo(Song::class);
    }
}
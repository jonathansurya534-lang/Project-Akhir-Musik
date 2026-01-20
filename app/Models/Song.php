<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'artist_id', 
        'album_id', 
        'file_path', 
        'cover_path', // SESUAIKAN DENGAN TINKER TADI
        'duration',
        'is_premium_only' 
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }

    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}
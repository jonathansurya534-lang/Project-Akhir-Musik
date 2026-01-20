<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// PASTIKAN BARIS INI TULISANNYA 'User', BUKAN 'UserController'
class User extends Authenticatable 
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'membership', 'premium_until',
    ];

    // ... sisa relasi yang sudah Anda buat (playlists, likedSongs, dll)
}
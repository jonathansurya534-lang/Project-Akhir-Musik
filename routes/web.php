<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\MusicManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

/*
|--------------------------------------------------------------------------
| Web Routes - Musicfy Official
|--------------------------------------------------------------------------
*/

// ======================================================
// REDIRECT AWAL BERDASARKAN ROLE
// ======================================================
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ======================================================
// FIX LOGOUT METHOD (CADANGAN UNTUK MENGHINDARI ERROR 405)
// Letakkan di luar agar bisa diakses kapan saja jika terjadi error method
// ======================================================
Route::get('/logout', [AuthenticatedSessionController::class, 'destroy']);

// ======================================================
// ROUTE USER (AUTH)
// ======================================================
Route::middleware(['auth'])->group(function () {

    // DASHBOARD USER
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::get('/search', [UserController::class, 'search'])->name('search.songs');

    // PREMIUM
    Route::get('/upgrade', fn () => view('user.upgrade'))->name('premium.upgrade');
    Route::post('/upgrade/process', [UserController::class, 'upgradeToPremium'])->name('premium.process');

    // INTERAKSI
    Route::post('/songs/{id}/like', [InteractionController::class, 'toggleLike'])->name('songs.like');
    Route::post('/songs/{id}/comment', [InteractionController::class, 'storeComment'])->name('songs.comment');
    Route::get('/songs/{id}/comments', [InteractionController::class, 'getComments'])->name('songs.comments');

    // PLAYLIST
    Route::get('/api/user/playlists', [PlaylistController::class, 'getUserPlaylists'])->name('api.playlists');
    Route::resource('playlists', PlaylistController::class);
    Route::post('/playlist/quick-add', [PlaylistController::class, 'addSong'])->name('playlist.quickAdd');

    // KOLEKSI 
    Route::get('/collection/liked', [PlaylistController::class, 'likedSongs'])->name('liked.songs');
    Route::get('/collection', [PlaylistController::class, 'likedSongs'])->name('koleksi'); 

    // LOGOUT (STANDAR POST)
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// ======================================================
// ROUTE ADMIN (AUTH + ADMIN)
// ======================================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [MusicManagementController::class, 'dashboard'])->name('dashboard');

        // USERS MANAGEMENT
        Route::get('/users', [AdminController::class, 'userIndex'])->name('users.index');

        // =================== SONGS ===================
        Route::get('/songs', [MusicManagementController::class, 'index'])->name('songs.index');
        Route::get('/songs/create', [MusicManagementController::class, 'create'])->name('songs.create');
        Route::post('/songs', [MusicManagementController::class, 'store'])->name('songs.store');
        Route::get('/songs/{id}/edit', [MusicManagementController::class, 'edit'])->name('songs.edit');
        Route::put('/songs/{id}', [MusicManagementController::class, 'update'])->name('songs.update');
        Route::delete('/songs/{id}', [MusicManagementController::class, 'destroy'])->name('songs.destroy');

        // =================== ARTISTS ===================
        Route::get('/artists', [MusicManagementController::class, 'artistIndex'])->name('artists.index');
        Route::get('/artists/create', [MusicManagementController::class, 'artistCreate'])->name('artists.create');
        Route::post('/artists', [MusicManagementController::class, 'artistStore'])->name('artists.store');
        Route::delete('/artists/{id}', [MusicManagementController::class, 'artistDestroy'])->name('artists.destroy');

        // =================== ALBUMS ===================
        Route::get('/albums', [MusicManagementController::class, 'albumIndex'])->name('albums.index');
        Route::post('/albums', [MusicManagementController::class, 'albumStore'])->name('albums.store');
        Route::delete('/albums/{id}', [MusicManagementController::class, 'albumDestroy'])->name('albums.destroy');

        // =================== COMMENTS & LIKES ===================
        Route::get('/comments', [MusicManagementController::class, 'komentarIndex'])->name('comments.index');
        Route::delete('/comments/{id}', [MusicManagementController::class, 'komentarDestroy'])->name('comments.destroy');
        Route::get('/likes', [MusicManagementController::class, 'likesIndex'])->name('likes.index');
    });

require __DIR__.'/auth.php';
<?php

namespace App\Http\Controllers;

use App\Models\Interaction;
use App\Models\Song;
use App\Models\Comment; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InteractionController extends Controller
{
    /**
     * Fitur Like: Logika Toggle (Tambah/Hapus Like)
     * Dapat digunakan oleh User FREE maupun PREMIUM.
     * Data ini akan otomatis masuk ke tabel 'interactions' untuk statistik Admin.
     */
    public function toggleLike($id)
    {
        // 1. Cek Autentikasi
        if (!Auth::check()) {
            return response()->json(['message' => 'Silakan login terlebih dahulu'], 401);
        }

        $song = Song::find($id);
        if (!$song) {
            return response()->json(['message' => 'Lagu tidak ditemukan'], 404);
        }

        // 2. Cari interaksi lama atau buat baru jika belum ada
        $interaction = Interaction::where('user_id', Auth::id())
                                  ->where('song_id', $id)
                                  ->first();

        if ($interaction) {
            // Jika sudah ada interaksi, balikkan status is_liked (Toggle)
            $interaction->is_liked = !$interaction->is_liked;
            $interaction->save();
        } else {
            // Jika belum pernah ada interaksi, buat record baru
            $interaction = Interaction::create([
                'user_id' => Auth::id(),
                'song_id' => $id,
                'is_liked' => true
            ]);
        }

        // 3. Response untuk Frontend (JS)
        return response()->json([
            'success' => true,
            'is_liked' => (bool)$interaction->is_liked,
            'message' => $interaction->is_liked ? 'Berhasil ditambah ke Koleksi' : 'Dihapus dari Koleksi'
        ]);
    }

    /**
     * Fitur Komentar: Menyimpan ke tabel 'comments'
     * Dibatasi: Hanya untuk user PREMIUM.
     */
    public function storeComment(Request $request, $id)
    {
        // 1. Cek Autentikasi & Membership
        if (!Auth::check()) {
            return response()->json(['message' => 'Silakan login terlebih dahulu'], 401);
        }

        if (Auth::user()->membership !== 'premium') {
            return response()->json([
                'success' => false,
                'message' => 'Fitur komentar hanya tersedia untuk akun Premium.'
            ], 403);
        }

        // 2. Validasi Input
        $request->validate([
            'comment' => 'required|string|max:500', 
        ]);

        // 3. Simpan Komentar
        $comment = Comment::create([
            'user_id' => Auth::id(),
            'song_id' => $id,
            'content' => $request->comment 
        ]);

        // Load relasi user agar nama muncul di modal tanpa refresh
        $comment->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Komentar Anda telah diposting!',
            'comment' => $comment
        ]);
    }

    /**
     * Fitur Ambil Komentar: Digunakan untuk menampilkan list komentar di Modal
     */
    public function getComments($id)
    {
        $comments = Comment::with('user')
            ->where('song_id', $id)
            ->latest()
            ->get();

        return response()->json($comments);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // User mengirim komentar
  public function store(Request $request, $songId)
{
    $request->validate(['content' => 'required|string|max:500']);

    Comment::create([
        'user_id' => auth()->id(),
        'song_id' => $songId,
        'content' => $request->content,
    ]);

    // Hitung total komentar untuk lagu ini
    $count = Comment::where('song_id', $songId)->count();

    return response()->json([
        'message' => 'Komentar berhasil dikirim!',
        'comment_count' => $count
    ]);
}
    // Admin melihat semua komentar (Untuk halaman Admin)
    public function index()
    {
        $comments = Comment::with(['user', 'song'])->latest()->get();
        return view('admin.comments.index', compact('comments'));
    }

    // Admin menghapus komentar
    public function destroy($id)
    {
        Comment::findOrFail($id)->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
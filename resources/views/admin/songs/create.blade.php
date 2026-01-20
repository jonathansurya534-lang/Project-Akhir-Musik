@extends('layouts.admin')

@section('content')
<div class="p-8">
    <h1 class="text-3xl font-black text-white mb-6 uppercase tracking-tighter">Upload Lagu Baru</h1>
    
    <div class="bg-[#181818] p-8 rounded-[2rem] border border-white/5 max-w-2xl shadow-2xl">
        <form action="{{ route('admin.songs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <label class="block text-zinc-400 text-xs font-black uppercase mb-2">Judul Lagu</label>
                <input type="text" name="title" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white outline-none focus:border-green-500" required>
            </div>

            <div>
                <label class="block text-zinc-400 text-xs font-black uppercase mb-2">Artis</label>
                <select name="artist_id" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white outline-none" required>
                    @foreach($artists as $artist)
                        <option value="{{ $artist->id }}" class="bg-zinc-900">{{ $artist->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-zinc-400 text-xs font-black uppercase mb-2">File Audio (MP3)</label>
                    <input type="file" name="audio_file" class="text-white text-xs" accept=".mp3" required>
                </div>
                <div>
                    <label class="block text-zinc-400 text-xs font-black uppercase mb-2">Cover Image</label>
                    <input type="file" name="cover_image" class="text-white text-xs" accept="image/*">
                </div>
            </div>

            <div class="bg-white/5 p-5 rounded-2xl border border-white/5 flex items-center justify-between">
                <div>
                    <h4 class="text-white font-bold text-sm flex items-center gap-2">
                        <i class="fa-solid fa-crown text-yellow-500"></i> Konten Premium
                    </h4>
                    <p class="text-[10px] text-zinc-500 uppercase font-black">Hanya untuk member berbayar</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_premium_only" value="1" class="sr-only peer">
                    <div class="w-11 h-6 bg-zinc-700 rounded-full peer peer-checked:bg-yellow-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                </label>
            </div>

            <button type="submit" class="w-full bg-green-500 hover:bg-green-400 text-black font-black py-4 rounded-xl shadow-lg transition-transform active:scale-95">
                PUBLIKASIKAN LAGU
            </button>
        </form>
    </div>
</div>
@endsection
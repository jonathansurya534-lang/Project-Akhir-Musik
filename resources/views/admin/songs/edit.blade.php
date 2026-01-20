@extends('layouts.admin')

@section('content')
<div class="p-8 bg-[#121212] min-h-screen">
    <div class="max-w-3xl">
        <h1 class="text-3xl font-black text-white mb-8 uppercase tracking-tighter text-green-500">Edit Lagu</h1>

        <form action="{{ route('admin.songs.update', $song->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-[#181818] p-6 rounded-2xl border border-white/5">
                <label class="block text-zinc-500 text-[10px] font-black uppercase mb-3">Judul Lagu</label>
                <input type="text" name="title" value="{{ $song->title }}" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white focus:border-green-500 outline-none transition-all" required>
            </div>

            <div class="bg-[#181818] p-6 rounded-2xl border border-white/5">
                <label class="block text-zinc-500 text-[10px] font-black uppercase mb-3">Pilih Artis</label>
                <select name="artist_id" class="w-full bg-white/5 border border-white/10 rounded-xl p-4 text-white outline-none">
                    @foreach($artists as $artist)
                        <option value="{{ $artist->id }}" {{ $song->artist_id == $artist->id ? 'selected' : '' }} class="bg-[#181818]">{{ $artist->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="bg-[#181818] p-6 rounded-2xl border border-white/5 flex items-center gap-6">
                <img src="{{ asset('storage/' . $song->cover_image) }}" class="w-24 h-24 rounded-xl object-cover border border-white/10">
                <div class="flex-1">
                    <label class="block text-zinc-500 text-[10px] font-black uppercase mb-2">Ganti Cover (Opsional)</label>
                    <input type="file" name="cover_image" class="text-xs text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-green-500 file:text-black">
                </div>
            </div>

            <div class="bg-yellow-500/5 p-6 rounded-2xl border border-yellow-500/10 flex items-center justify-between">
                <div>
                    <h4 class="text-white font-bold flex items-center gap-2 italic">
                        <i class="fa-solid fa-crown text-yellow-500"></i> STATUS PREMIUM
                    </h4>
                    <p class="text-[10px] text-zinc-500 font-black uppercase mt-1">Aktifkan untuk mengunci lagu ini</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_premium_only" value="1" class="sr-only peer" {{ $song->is_premium_only ? 'checked' : '' }}>
                    <div class="w-14 h-7 bg-zinc-800 rounded-full peer peer-checked:bg-yellow-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:after:translate-x-full"></div>
                </label>
            </div>

            <button type="submit" class="w-full bg-green-500 hover:bg-green-400 text-black font-black py-5 rounded-2xl transition-all transform hover:scale-[1.01] active:scale-95 shadow-xl shadow-green-500/20 uppercase tracking-widest">
                SIMPAN PERUBAHAN
            </button>
        </form>
    </div>
</div>
@endsection
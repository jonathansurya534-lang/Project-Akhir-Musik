@extends('layouts.admin')

@section('content')
<div class="p-8 min-h-screen bg-[#121212]">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tighter uppercase">Manajemen Lagu</h1>
            <p class="text-zinc-500 font-medium mt-1">Total koleksi: <span class="text-green-500">{{ $songs->total() }} Lagu</span></p>
        </div>
        <a href="{{ route('admin.songs.create') }}" class="group bg-[#1db954] hover:bg-[#1ed760] text-black font-black px-8 py-4 rounded-full flex items-center gap-3 transition-all transform hover:scale-105 shadow-xl shadow-green-500/20">
            <i class="fa-solid fa-plus transition-transform group-hover:rotate-90"></i>
            UPLOAD LAGU BARU
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 rounded-2xl text-green-500 flex items-center gap-3">
        <i class="fa-solid fa-circle-check"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-[#181818] rounded-[2.5rem] border border-white/5 shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-zinc-500 text-[11px] font-black uppercase tracking-[0.2em] border-b border-white/5">
                        <th class="p-8">Judul & Artis</th>
                        <th class="p-8">Tipe Konten</th>
                        <th class="p-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @foreach($songs as $song)
                    <tr class="group hover:bg-white/[0.03] transition-all duration-300">
                        <td class="p-8">
                            <div class="flex items-center gap-5">
                                <div class="relative w-14 h-14 shrink-0 shadow-2xl">
                                    {{-- PERBAIKAN LOGIKA GAMBAR --}}
                                    @php
                                        $coverUrl = ($song->cover_path && Storage::disk('public')->exists($song->cover_path)) 
                                                    ? asset('storage/' . $song->cover_path) 
                                                    : asset('images/default-album.png');
                                    @endphp
                                    
                                    <img src="{{ $coverUrl }}" 
                                         alt="Cover"
                                         class="w-full h-full object-cover rounded-xl border border-white/10 group-hover:border-green-500/50 transition-colors"
                                         onerror="this.src='{{ asset('images/default-album.png') }}'">
                                    
                                    @if($song->is_premium_only)
                                    <div class="absolute -top-2 -right-2 w-6 h-6 bg-yellow-500 rounded-full flex items-center justify-center border-2 border-[#181818] shadow-lg">
                                        <i class="fa-solid fa-crown text-[10px] text-black"></i>
                                    </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="text-white font-black text-lg leading-tight group-hover:text-green-400 transition-colors">{{ $song->title }}</div>
                                    <div class="text-zinc-500 font-bold text-sm mt-1 uppercase tracking-wider">{{ $song->artist->name ?? 'Unknown Artist' }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="p-8">
                            @if($song->is_premium_only)
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500/10 border border-yellow-500/20 rounded-full">
                                <span class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                <span class="text-yellow-500 text-[10px] font-black uppercase tracking-widest">Premium Only</span>
                            </div>
                            @else
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 rounded-full">
                                <span class="w-2 h-2 bg-zinc-500 rounded-full"></span>
                                <span class="text-zinc-400 text-[10px] font-black uppercase tracking-widest">Free Content</span>
                            </div>
                            @endif
                        </td>

                        <td class="p-8 text-right">
                            <div class="flex justify-end items-center gap-3">
                                <a href="{{ route('admin.songs.edit', $song->id) }}" class="w-11 h-11 bg-white/5 hover:bg-white/10 border border-white/5 rounded-2xl flex items-center justify-center text-zinc-400 hover:text-white transition-all transform hover:-translate-y-1">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                
                                <form action="{{ route('admin.songs.destroy', $song->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus lagu permanen?')" class="w-11 h-11 bg-red-500/5 hover:bg-red-500/20 border border-red-500/10 rounded-2xl flex items-center justify-center text-red-500/50 hover:text-red-500 transition-all transform hover:-translate-y-1">
                                        <i class="fa-solid fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($songs->hasPages())
        <div class="p-8 bg-black/20 border-t border-white/5 custom-pagination">
            {{ $songs->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #121212; }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #444; }

    /* Pagination Styling */
    .custom-pagination nav { display: flex; justify-content: space-between; align-items: center; }
    .custom-pagination nav svg { width: 20px; fill: currentColor; }
    .custom-pagination .relative.inline-flex { border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); }
    .custom-pagination a, .custom-pagination span { background-color: #181818 !important; color: #a1a1aa !important; border: none !important; }
    .custom-pagination span[aria-current="page"] span { background-color: #1db954 !important; color: black !important; font-weight: 800; }
</style>
@endsection
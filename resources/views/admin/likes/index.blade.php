@extends('layouts.admin')

@section('content')
<div class="p-8 min-h-screen bg-[#121212]">
    <div class="mb-10">
        <h1 class="text-4xl font-black text-white tracking-tighter uppercase">Statistik Lagu Terpopuler</h1>
        <p class="text-zinc-500 font-medium mt-1">Lagu dengan interaksi Like terbanyak oleh pengguna.</p>
    </div>

    <div class="bg-[#181818] rounded-[2.5rem] border border-white/5 shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-zinc-500 text-[11px] font-black uppercase tracking-[0.2em] border-b border-white/5">
                        <th class="p-8 w-24">Peringkat</th>
                        <th class="p-8">Informasi Lagu</th>
                        <th class="p-8 text-center">Total Like</th>
                        <th class="p-8 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.03]">
                    @forelse($popularSongs as $index => $song)
                    <tr class="group hover:bg-white/[0.03] transition-all duration-300">
                        <td class="p-8">
                            @if($index == 0)
                                <div class="w-10 h-10 bg-yellow-500 text-black rounded-full flex items-center justify-center font-black shadow-lg shadow-yellow-500/20">1</div>
                            @elseif($index == 1)
                                <div class="w-10 h-10 bg-zinc-300 text-black rounded-full flex items-center justify-center font-black">2</div>
                            @elseif($index == 2)
                                <div class="w-10 h-10 bg-orange-400 text-black rounded-full flex items-center justify-center font-black">3</div>
                            @else
                                <span class="text-zinc-500 font-bold ml-4">#{{ $index + 1 }}</span>
                            @endif
                        </td>

                        <td class="p-8">
                            <div class="flex items-center gap-5">
                                <div class="w-12 h-12 shrink-0">
                                    <img src="{{ $song->cover_path ? asset('storage/' . $song->cover_path) : asset('images/default-album.png') }}" 
                                         class="w-full h-full object-cover rounded-lg shadow-lg border border-white/10 group-hover:border-green-500/50 transition-colors">
                                </div>
                                <div>
                                    <div class="text-white font-black text-lg leading-tight group-hover:text-green-400 transition-colors">{{ $song->title }}</div>
                                    <div class="text-zinc-500 font-bold text-xs uppercase tracking-widest mt-1">{{ $song->artist->name ?? 'Artist Unknown' }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="p-8 text-center">
                            <div class="inline-flex items-center gap-3 px-6 py-2 bg-green-500/10 border border-green-500/20 rounded-full">
                                <i class="fa-solid fa-heart text-green-500 animate-pulse"></i>
                                <span class="text-green-500 text-lg font-black tracking-tighter">{{ number_format($song->likes_count) }}</span>
                            </div>
                        </td>

                        <td class="p-8 text-right">
                            @if($song->is_premium_only)
                                <span class="text-[10px] font-black uppercase bg-yellow-500 text-black px-3 py-1 rounded-md">Premium</span>
                            @else
                                <span class="text-[10px] font-black uppercase bg-white/10 text-zinc-400 px-3 py-1 rounded-md">Free</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <i class="fa-solid fa-heart-crack text-5xl text-zinc-700"></i>
                                <p class="text-zinc-500 font-bold tracking-wider">BELUM ADA DATA INTERAKSI LAGU</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    /* Custom Scrollbar agar tidak merusak UI */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #121212; }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #444; }
</style>
@endsection
{{-- Header Playlist --}}
<div class="flex flex-col md:flex-row items-end gap-6 mb-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="w-48 h-48 bg-gradient-to-br from-indigo-700 to-blue-300 rounded shadow-2xl flex items-center justify-center text-white text-7xl flex-shrink-0">
        <i class="fa-solid fa-heart"></i>
    </div>
    <div class="flex flex-col gap-2">
        <p class="text-xs font-bold uppercase text-white">Playlist</p>
        <h1 class="text-white text-5xl md:text-7xl font-black">{{ $title }}</h1>
        <div class="flex items-center gap-2 mt-4">
            <span class="font-bold text-white">{{ Auth::user()->name }}</span>
            <span class="text-zinc-400">• {{ $songs->count() }} lagu</span>
        </div>
    </div>
</div>

{{-- Baris Kontrol --}}
<div class="flex items-center gap-4 mb-8">
    <button class="w-14 h-14 bg-[#1db954] rounded-full flex items-center justify-center text-black hover:scale-105 transition shadow-lg">
        <i class="fa-solid fa-play text-xl"></i>
    </button>
</div>

{{-- Tabel Lagu --}}
<div class="w-full">
    <table class="w-full text-left border-separate border-spacing-y-2">
        <thead class="text-zinc-400 border-b border-zinc-800 text-sm uppercase tracking-wider">
            <tr>
                <th class="px-4 py-2 w-12 font-medium">#</th>
                <th class="px-4 py-2 font-medium">Judul</th>
                <th class="px-4 py-2 font-medium hidden md:table-cell">Album</th>
                <th class="px-4 py-2 text-right font-medium">
                    <i class="fa-regular fa-clock"></i>
                </th>
            </tr>
        </thead>
        <tbody class="before:block before:h-4">
            @forelse($songs as $index => $song)
                <tr class="hover:bg-white/10 group transition-colors cursor-pointer" 
                    onclick="playMusic('{{ asset('storage/' . $song->file_path) }}', '{{ $song->title }}', '{{ $song->artist->name }}', '{{ asset('storage/' . $song->cover_path) }}', {{ $song->id }})">
                    
                    <td class="px-4 py-3 text-zinc-400 rounded-l-md group-hover:text-white">
                        <span class="group-hover:hidden">{{ $index + 1 }}</span>
                        <i class="fa-solid fa-play hidden group-hover:inline text-white text-xs"></i>
                    </td>
                    
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/' . $song->cover_path) }}" class="w-10 h-10 rounded shadow-lg" alt="Cover">
                            <div class="flex flex-col">
                                <span class="text-white font-bold line-clamp-1">{{ $song->title }}</span>
                                <span class="text-zinc-400 text-sm group-hover:text-white transition-colors">{{ $song->artist->name }}</span>
                            </div>
                        </div>
                    </td>
                    
                    <td class="px-4 py-3 text-zinc-400 hidden md:table-cell">
                        {{ $song->album->name ?? 'Single' }}
                    </td>
                    
                    <td class="px-4 py-3 text-right text-zinc-400 rounded-r-md">
                        <div class="flex items-center justify-end gap-4">
                            {{-- Tombol Like (Opsional jika ingin interaktif di dalam list) --}}
                            <button onclick="event.stopPropagation(); toggleLike({{ $song->id }}, this)" class="text-[#1db954] opacity-0 group-hover:opacity-100 transition-opacity">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                            <span class="text-sm">3:45</span> {{-- Contoh durasi statis --}}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-4 text-zinc-500">
                            <i class="fa-solid fa-music text-5xl"></i>
                            <p class="text-lg">Belum ada lagu di koleksi ini.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
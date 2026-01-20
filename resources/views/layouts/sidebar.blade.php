<div class="flex flex-col h-full bg-black p-3 space-y-2">
    {{-- Logo Section --}}
    <div class="bg-[#121212] rounded-lg p-4 mb-2">
        <h3 class="text-white text-xl font-bold flex items-center gap-2">
            <i class="fa-brands fa-spotify text-3xl text-white"></i> Musicfy
        </h3>
    </div>

    {{-- Main Nav Section --}}
    <div class="bg-[#121212] rounded-lg flex-1 p-3 flex flex-col gap-4 overflow-hidden">
        <nav class="space-y-4">
            {{-- Home --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-zinc-400' }} hover:text-white transition font-bold">
                <i class="fa-solid fa-house text-xl"></i> Home
            </a>
            {{-- Search --}}
            <a href="{{ route('search.songs') }}" class="flex items-center gap-4 {{ request()->routeIs('search.songs') ? 'text-white' : 'text-zinc-400' }} hover:text-white transition font-bold">
                <i class="fa-solid fa-magnifying-glass text-xl"></i> Cari
            </a>
        </nav>

        {{-- Library Section --}}
        <div class="mt-4 pt-4 border-t border-zinc-800 flex-1 flex flex-col overflow-hidden">
            <div class="flex items-center justify-between text-zinc-400 mb-4 px-1 group transition">
                <div class="flex items-center gap-2 font-bold cursor-default">
                    <i class="fa-solid fa-book text-xl"></i> Koleksi Kamu
                </div>
                {{-- Tombol Plus --}}
                <a href="{{ route('playlists.create') }}" class="hover:text-white transition p-1 hover:bg-zinc-800 rounded-full" title="Buat Playlist">
                    <i class="fa-solid fa-plus text-lg"></i>
                </a>
            </div>
            
            <div id="sidebar-playlists" class="flex-1 overflow-y-auto custom-scrollbar space-y-2">
                {{-- 1. Liked Songs --}}
                {{-- Menggunakan route 'liked.songs' yang ada di web.php Anda --}}
                <a href="{{ route('liked.songs') }}" class="flex items-center gap-3 group cursor-pointer transition-all hover:bg-zinc-900/50 p-2 rounded-md {{ request()->routeIs('liked.songs') ? 'bg-zinc-900' : '' }}">
                    <div class="w-12 h-12 flex-shrink-0 bg-gradient-to-br from-indigo-700 to-blue-300 rounded flex items-center justify-center text-white shadow-lg transition group-hover:scale-105">
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold {{ request()->routeIs('liked.songs') ? 'text-white' : 'text-zinc-300' }} group-hover:text-white transition">Lagu Disukai</span>
                        <span class="text-[11px] text-zinc-500 font-bold uppercase tracking-wider">Playlist</span>
                    </div>
                </a>

                {{-- 2. Daftar Playlist User --}}
                @isset($userPlaylists)
                    @foreach($userPlaylists as $playlist)
                    <a href="{{ route('playlists.show', $playlist->id) }}" class="flex items-center gap-3 group cursor-pointer transition-all hover:bg-zinc-900/50 p-2 rounded-md {{ request()->is('playlists/'.$playlist->id) ? 'bg-zinc-900 text-white' : '' }}">
                        <div class="w-12 h-12 flex-shrink-0 bg-zinc-800 rounded flex items-center justify-center text-zinc-500 shadow-lg group-hover:text-white transition group-hover:scale-105">
                            <i class="fa-solid fa-music text-lg"></i>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-sm font-bold text-zinc-300 group-hover:text-white transition truncate w-32">{{ $playlist->name }}</span>
                            <span class="text-[11px] text-zinc-500 font-bold truncate">Playlist • {{ Auth::user()->name }}</span>
                        </div>
                    </a>
                    @endforeach
                @endisset
            </div>
        </div>

        {{-- PROMO BANNER --}}
        @auth
            @if(Auth::user()->membership !== 'premium')
            <div class="bg-gradient-to-br from-green-600 to-green-900 p-4 rounded-lg mt-4 shadow-lg border border-white/10">
                <p class="text-xs font-black uppercase tracking-tighter text-white/80 mb-1">Promo Terbatas</p>
                <p class="text-sm font-bold text-white mb-3 leading-tight">Dapatkan 320kbps & Bebas Iklan Sekarang!</p>
                <a href="{{ route('premium.upgrade') }}" class="inline-block w-full text-center bg-white text-black text-xs font-black py-2 rounded-full hover:scale-105 transition active:scale-95">
                    UPGRADE
                </a>
            </div>
            @endif
        @endauth

        {{-- Admin Panel Section --}}
        @if(auth()->user()->role === 'admin')
        <div class="mt-4 pb-4 pt-4 border-t border-zinc-800">
            <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest mb-4 px-2">Admin Panel</p>
            
            <a href="{{ route('admin.songs.index') }}" class="flex items-center gap-3 px-2 mb-2 text-zinc-400 {{ request()->routeIs('admin.songs.*') ? 'text-white' : '' }} hover:text-white text-sm font-bold transition">
                <i class="fa-solid fa-music"></i> Manajemen Lagu
            </a>
            
            {{-- PERBAIKAN: Menggunakan admin.users.index sesuai web.php --}}
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-2 text-zinc-400 {{ request()->routeIs('admin.users.index') ? 'text-white' : '' }} hover:text-white text-sm font-bold transition">
                <i class="fa-solid fa-users"></i> Manajemen User
            </a>
        </div>
        @endif

        {{-- Logout Section --}}
        <div class="pt-4 border-t border-zinc-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-2 text-zinc-400 hover:text-red-500 text-sm font-bold w-full transition group text-left">
                    <i class="fa-solid fa-right-from-bracket group-hover:translate-x-1 transition-transform"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>
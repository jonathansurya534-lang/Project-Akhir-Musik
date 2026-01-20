<nav x-data="{ open: false }" class="bg-[#121212]/80 backdrop-blur-md border-b border-zinc-800 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <div class="flex items-center gap-4 flex-1">
                {{-- Tombol Back --}}
                <div class="hidden md:flex items-center gap-2 mr-2">
                    <button onclick="window.history.back()" class="w-8 h-8 bg-black/40 rounded-full flex items-center justify-center hover:bg-black/60 transition group">
                        <svg class="w-5 h-5 text-zinc-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                </div>

                {{-- Form Pencarian --}}
                <div class="relative w-full max-w-md">
                    <form action="{{ route('search.songs') }}" method="GET" class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input  
                            type="text" 
                            name="query" 
                            value="{{ request('query') }}"
                            placeholder="Apa yang ingin kamu dengarkan?" 
                            class="block w-full bg-[#242424] border-none rounded-full py-2 pl-10 pr-3 text-sm text-white placeholder-zinc-400 focus:ring-1 focus:ring-white focus:bg-[#2a2a2a] transition-all"
                            autocomplete="off"
                        >
                        {{-- Memungkinkan pencarian saat menekan Enter --}}
                        <button type="submit" class="hidden"></button>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-4">
                {{-- Box Nama & Avatar --}}
                <div class="flex items-center gap-3 bg-black/40 py-1 pl-1 pr-4 rounded-full border border-zinc-800 hover:bg-zinc-800/50 transition cursor-default group">
                    {{-- Foto Profil --}}
                    <div class="w-7 h-7 bg-zinc-700 rounded-full flex items-center justify-center text-[10px] text-white font-bold uppercase overflow-hidden border border-zinc-600">
                        @auth
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/'.Auth::user()->avatar) }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            @endif
                        @else
                            <i class="fa-solid fa-user text-xs"></i>
                        @endauth
                    </div>
                    
                    {{-- Info User & Status --}}
                    <div class="flex flex-col">
                        <span class="text-white text-[13px] font-bold tracking-tight hidden sm:inline leading-none">
                            {{ Auth::user()->name ?? 'Guest' }}
                        </span>
                        @auth
                            {{-- Penyesuaian: Menggunakan kolom 'membership' agar sinkron dengan Sidebar & Player --}}
                            @if(Auth::user()->membership === 'premium')
                                <span class="text-[9px] text-yellow-500 font-black uppercase tracking-tighter leading-none mt-0.5 flex items-center gap-1">
                                    <i class="fa-solid fa-crown text-[7px]"></i> Premium
                                </span>
                            @else
                                <span class="text-[9px] text-zinc-500 font-bold uppercase tracking-tighter leading-none mt-0.5">Free Plan</span>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>
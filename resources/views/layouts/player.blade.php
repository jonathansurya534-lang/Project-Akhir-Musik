<div class="flex items-center justify-between h-full max-w-full px-4 group/player bg-[#000] border-t border-white/5 shadow-2xl relative z-[100]">
    
    {{-- Bagian Kiri: Informasi Lagu --}}
    <div class="flex items-center gap-4 w-[30%] min-w-[220px]">
        <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg border border-white/10 flex-shrink-0">
            @php 
                $firstSong = isset($recentSongs) ? $recentSongs->first() : null;
                $currentCover = $firstSong ? asset('storage/'.$firstSong->cover_path) : '';
            @endphp
            <img id="player-cover" src="{{ $currentCover }}" 
                 class="w-14 h-14 object-cover transition-transform duration-700 group-hover:scale-110 {{ !$firstSong ? 'hidden' : '' }}"
                 onerror="this.src='https://via.placeholder.com/150?text=Music'">
            <div id="player-placeholder" class="w-14 h-14 bg-zinc-900 flex items-center justify-center {{ $firstSong ? 'hidden' : '' }}">
                <i class="fa-solid fa-music text-zinc-700"></i>
            </div>
        </div>
        
        <div class="overflow-hidden">
            <div id="player-title" class="text-[14px] font-bold text-white truncate hover:text-[#1db954] transition cursor-pointer">
                {{ $firstSong->title ?? 'Pilih Lagu...' }}
            </div>
            <div id="player-artist" class="text-[11px] text-zinc-400 hover:text-white transition truncate cursor-pointer">
                {{ $firstSong->artist->name ?? 'Musicfy Stream' }}
            </div>
        </div>

        @if($firstSong)
        <div class="flex items-center gap-4 ml-4">
            <button onclick="handleLike({{ $firstSong->id }}, this)" class="focus:outline-none transform hover:scale-125 transition active:scale-90">
                <i class="fa-regular fa-heart text-zinc-400 hover:text-[#1db954] text-base"></i>
            </button>
            <button onclick="openCommentModal({{ $firstSong->id }})" class="focus:outline-none transform hover:scale-125 transition">
                <i class="fa-regular fa-comment text-zinc-400 hover:text-white text-base"></i>
            </button>
        </div>
        @endif
    </div>

    {{-- Bagian Tengah: Playback Controls --}}
    <div class="flex flex-col items-center flex-1 max-w-[45%] gap-2">
        <div class="flex items-center gap-6">
            <button class="text-zinc-400 hover:text-[#1db954] transition text-sm transform hover:scale-110"><i class="fa-solid fa-shuffle"></i></button>
            <button onclick="skipTime(-10)" class="text-xl text-zinc-300 hover:text-white transition transform active:scale-90"><i class="fa-solid fa-backward-step"></i></button>
            
            <button onclick="togglePlayPause()" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:scale-110 transition active:scale-95 shadow-lg group/play">
                <i id="main-play-btn" class="fa-solid fa-play text-black text-sm ml-0.5"></i>
            </button>
            
            <button onclick="skipTime(10)" class="text-xl text-zinc-300 hover:text-white transition transform active:scale-90"><i class="fa-solid fa-forward-step"></i></button>
            <button class="text-zinc-400 hover:text-[#1db954] transition text-sm transform hover:scale-110"><i class="fa-solid fa-repeat"></i></button>
        </div>

        {{-- Progress Bar --}}
        <div class="w-full flex items-center gap-3 group/progress">
            <span id="current-time" class="text-[10px] text-zinc-500 font-bold min-w-[35px] text-right tabular-nums">0:00</span>
            <div id="progress-container" class="flex-1 h-1 bg-zinc-800 rounded-full relative cursor-pointer group-hover/progress:h-1.5 transition-all overflow-hidden" onclick="seek(event)">
                <div id="player-progress-fill" class="absolute h-full bg-white group-hover/progress:bg-[#1db954] transition-all rounded-full" style="width: 0%"></div>
            </div>
            <span id="total-duration" class="text-[10px] text-zinc-500 font-bold min-w-[35px] tabular-nums">0:00</span>
        </div>
    </div>

    {{-- Bagian Kanan: Volume --}}
    <div class="flex items-center justify-end gap-4 w-[30%] min-w-[180px]">
        <div class="flex items-center gap-2 group/vol w-32">
            <i id="volume-icon" class="fa-solid fa-volume-high text-zinc-400 text-sm w-5"></i>
            <div class="flex-1 h-1 bg-zinc-800 rounded-full relative group-hover/vol:h-1.5 transition-all">
                <input type="range" min="0" max="1" step="0.01" value="1" id="volume-range-input" oninput="changeVolume(this.value)" 
                       class="absolute w-full h-full opacity-0 cursor-pointer z-20">
                <div id="volume-fill" class="absolute h-full bg-zinc-400 group-hover/vol:bg-[#1db954] transition-colors rounded-full z-10" style="width: 100%"></div>
            </div>
        </div>
        <button class="text-zinc-500 hover:text-white transition"><i class="fa-solid fa-expand text-[10px]"></i></button>
    </div>
</div>

<script>
    // Global Player Instance
    if (typeof window.musicPlayer === 'undefined') {
        window.musicPlayer = new Audio();
    }

    const membership = "{{ Auth::user()->membership ?? 'free' }}";

    function handlePlay(songPath, isPremium, songId, title, artist, coverPath) {
        if (isPremium == 1 && membership !== 'premium') {
            Swal.fire({
                title: 'Akses Premium',
                text: 'Lagu ini khusus member Premium.',
                icon: 'lock',
                background: '#121212',
                color: '#fff',
                confirmButtonColor: '#1db954'
            });
            return;
        }

        // Update UI
        document.getElementById('player-title').innerText = title;
        document.getElementById('player-artist').innerText = artist;
        const cover = document.getElementById('player-cover');
        const placeholder = document.getElementById('player-placeholder');
        
        cover.src = coverPath.startsWith('http') ? coverPath : `/storage/${coverPath}`;
        cover.classList.remove('hidden');
        placeholder.classList.add('hidden');

        // Play
        window.musicPlayer.src = songPath.startsWith('http') ? songPath : `/storage/${songPath}`;
        window.musicPlayer.play().then(() => updateBtn(true)).catch(console.error);
    }

    function togglePlayPause() {
        if (!window.musicPlayer.src) return;
        if (window.musicPlayer.paused) {
            window.musicPlayer.play();
            updateBtn(true);
        } else {
            window.musicPlayer.pause();
            updateBtn(false);
        }
    }

    function updateBtn(playing) {
        const btn = document.getElementById('main-play-btn');
        btn.className = playing ? 'fa-solid fa-pause text-black text-sm' : 'fa-solid fa-play text-black text-sm ml-0.5';
    }

    window.musicPlayer.addEventListener('timeupdate', () => {
        const curr = window.musicPlayer.currentTime;
        const dur = window.musicPlayer.duration;
        document.getElementById('current-time').innerText = formatTime(curr);
        if(!isNaN(dur)) {
            document.getElementById('total-duration').innerText = formatTime(dur);
            document.getElementById('player-progress-fill').style.width = (curr/dur*100) + '%';
        }
    });

    function seek(e) {
        if(!window.musicPlayer.duration) return;
        const container = document.getElementById('progress-container');
        const rect = container.getBoundingClientRect();
        const percent = (e.clientX - rect.left) / rect.width;
        window.musicPlayer.currentTime = percent * window.musicPlayer.duration;
    }

    function changeVolume(val) {
        window.musicPlayer.volume = val;
        document.getElementById('volume-fill').style.width = (val * 100) + '%';
        const icon = document.getElementById('volume-icon');
        if (val == 0) icon.className = 'fa-solid fa-volume-mute text-zinc-500 w-5';
        else if (val < 0.5) icon.className = 'fa-solid fa-volume-low text-zinc-400 w-5';
        else icon.className = 'fa-solid fa-volume-high text-zinc-400 w-5';
    }

    function skipTime(s) { window.musicPlayer.currentTime += s; }
    function formatTime(s) {
        const m = Math.floor(s/60);
        const sec = Math.floor(s%60);
        return `${m}:${sec < 10 ? '0'+sec : sec}`;
    }
</script>

<style>
    /* Reset Slider Appearance */
    #volume-range-input { -webkit-appearance: none; background: transparent; }
    #volume-range-input::-webkit-slider-thumb {
        -webkit-appearance: none;
        height: 12px; width: 12px;
        border-radius: 50%; background: #fff;
        cursor: pointer; opacity: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }
    .group\/vol:hover #volume-range-input::-webkit-slider-thumb { opacity: 1; }
</style>
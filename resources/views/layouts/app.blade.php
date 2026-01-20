<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Musicfy - Listen in Style</title>
    
    {{-- Assets --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --spotify-green: #1DB954;
            --premium-gold: #fbbf24;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #000; 
            margin: 0; 
            color: #fff;
        }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { 
            background: rgba(255, 255, 255, 0.1); 
            border-radius: 20px;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 280px 1fr; 
            grid-template-rows: 1fr 90px;    
            height: 100vh;
            gap: 12px;
            padding: 12px;
        }

        #main-content-container {
            background: linear-gradient(180deg, #222 0%, #121212 100%);
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        #main-content {
            flex: 1;
            overflow-y: auto;
        }

        footer {
            grid-column: 1 / span 2;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
        }
    </style>
</head>
<body class="antialiased overflow-hidden">
    
    <div id="toast-container" class="fixed bottom-[110px] right-5 z-[9999]"></div>

    <div class="main-layout">
        {{-- Sidebar --}}
        <aside class="flex flex-col overflow-hidden bg-[#121212] rounded-xl">
            @include('layouts.sidebar')
        </aside>

        {{-- Main Area --}}
        <div id="main-content-container">
            <div class="sticky top-0 z-50 bg-[#121212]/60 backdrop-blur-md px-6 py-4">
                @include('layouts.navigation')
            </div>

            <main id="main-content" class="custom-scrollbar">
                <div id="content-fade" class="transition-opacity duration-700 opacity-0">
                    @yield('content')
                </div>
            </main>
        </div>

        {{-- Music Player Footer --}}
        <footer>
            @include('layouts.player')
        </footer>
    </div>

    {{-- MODAL KOMENTAR --}}
    <div id="comment-modal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-[1000] backdrop-blur-sm p-4">
        <div class="bg-[#282828] w-full max-w-lg rounded-2xl p-6 shadow-2xl border border-white/10">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-comments text-[#1db954]"></i> Diskusi Lagu
                </h3>
                <button onclick="closeCommentModal()" class="text-zinc-400 hover:text-white transition">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <div id="comment-list" class="max-h-64 overflow-y-auto custom-scrollbar mb-4 space-y-3 p-1"></div>
            @auth
                <div class="space-y-3 pt-4 border-t border-white/5">
                    @if(Auth::user()->membership === 'premium')
                        <textarea id="comment-input" class="w-full bg-[#3e3e3e] text-white p-3 rounded-xl focus:outline-none focus:ring-1 focus:ring-[#1db954] transition mb-1 resize-none" rows="3" placeholder="Bagikan pendapatmu..."></textarea>
                        <button onclick="submitComment()" class="w-full bg-[#1db954] text-black font-black py-2.5 rounded-full hover:scale-[1.02] transition shadow-lg">Kirim Komentar</button>
                    @else
                        <div class="p-4 bg-yellow-500/10 border border-yellow-500/20 rounded-xl text-center">
                            <p class="text-xs text-zinc-400">Upgrade ke Premium untuk ikut berdiskusi.</p>
                            <a href="{{ route('premium.upgrade') }}" class="inline-block mt-2 text-white text-xs font-bold underline">Upgrade Sekarang</a>
                        </div>
                    @endif
                </div>
            @endauth
        </div>
    </div>

    <script>
        // SINKRONISASI GLOBAL: Gunakan window.musicPlayer yang sama dengan layouts.player
        if (!window.musicPlayer) {
            window.musicPlayer = new Audio();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const content = document.getElementById('content-fade');
            if(content) content.style.opacity = '1';
        });

        // NOTIFIKASI
        function showToast(message) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = 'bg-[#1db954] text-black px-6 py-3 rounded-xl font-bold shadow-2xl mb-3 flex items-center gap-3 transform translate-y-10 opacity-0 transition-all duration-300';
            toast.innerHTML = `<i class="fa-solid fa-circle-check"></i> <span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.classList.remove('translate-y-10', 'opacity-0'), 100);
            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // FUNGSI KOMENTAR
        function openCommentModal(id) {
            const modal = document.getElementById('comment-modal');
            const list = document.getElementById('comment-list');
            modal.dataset.songId = id;
            modal.classList.remove('hidden');
            list.innerHTML = '<div class="text-center py-10"><i class="fa-solid fa-circle-notch fa-spin text-3xl text-[#1db954]"></i></div>';
            
            fetch(`/songs/${id}/comments`)
                .then(res => res.json())
                .then(data => {
                    list.innerHTML = data.length > 0 ? data.map(c => `
                        <div class="bg-white/5 p-4 rounded-xl border border-white/5">
                            <div class="flex justify-between items-center mb-1">
                                <p class="text-sm font-bold text-[#1db954]">${c.user.name}</p>
                                <span class="text-[10px] text-zinc-500">${new Date(c.created_at).toLocaleDateString()}</span>
                            </div>
                            <p class="text-sm text-zinc-300">${c.content}</p>
                        </div>
                    `).join('') : '<p class="text-center py-10 opacity-30 italic text-sm">Belum ada diskusi.</p>';
                });
        }

        function submitComment() {
            const modal = document.getElementById('comment-modal');
            const songId = modal.dataset.songId;
            const input = document.getElementById('comment-input');
            const content = input.value;
            if (!content.trim()) return;

            fetch(`/songs/${songId}/comment`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ comment: content })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    showToast('Komentar terkirim!');
                    openCommentModal(songId); 
                }
            });
        }

        function closeCommentModal() {
            document.getElementById('comment-modal').classList.add('hidden');
        }

        // FUNGSI LIKE (Update icon yang ada di player juga)
        function handleLike(songId, element) {
            fetch(`/songs/${songId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const icons = document.querySelectorAll(`button[onclick*="handleLike(${songId}"] i`);
                    icons.forEach(icon => {
                        icon.className = data.is_liked ? 'fa-solid fa-heart text-red-500 text-lg' : 'fa-regular fa-heart text-zinc-400 text-lg hover:text-white';
                    });
                    showToast(data.message);
                }
            });
        }
    </script>
</body>
</html>
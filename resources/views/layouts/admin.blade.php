<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Musicfy</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-black p-5 border-r border-gray-800 sticky top-0 h-screen">
        <div class="mb-10 px-3">
            <h1 class="text-2xl font-bold text-green-500 italic">
                <i class="fa-solid fa-music mr-2"></i>Musicfy
            </h1>
            <p class="text-xs text-gray-500 mt-1 uppercase tracking-widest">
                Admin Dashboard
            </p>
        </div>

        <nav class="space-y-2">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center p-3 rounded-lg transition
               {{ request()->routeIs('admin.dashboard') ? 'bg-green-600 text-black font-bold' : 'hover:bg-gray-800 text-gray-400' }}">
                <i class="fa-solid fa-gauge-high mr-3 w-5"></i>
                Dashboard
            </a>

            <!-- SONGS -->
            <a href="{{ route('admin.songs.index') }}"
               class="flex items-center p-3 rounded-lg transition
               {{ request()->routeIs('admin.songs.*') ? 'bg-green-600 text-black font-bold' : 'hover:bg-gray-800 text-gray-400' }}">
                <i class="fa-solid fa-music mr-3 w-5"></i>
                Manajemen Lagu
            </a>

            <!-- ARTISTS -->
            <a href="{{ route('admin.artists.index') }}"
               class="flex items-center p-3 rounded-lg transition
               {{ request()->routeIs('admin.artists.*') ? 'bg-green-600 text-black font-bold' : 'hover:bg-gray-800 text-gray-400' }}">
                <i class="fa-solid fa-user-tie mr-3 w-5"></i>
                Profil Artis
            </a>

            <!-- COMMENTS -->
            <a href="{{ route('admin.comments.index') }}"
               class="flex items-center p-3 rounded-lg transition
               {{ request()->routeIs('admin.comments.*') ? 'bg-green-600 text-black font-bold' : 'hover:bg-gray-800 text-gray-400' }}">
                <i class="fa-solid fa-comments mr-3 w-5"></i>
                Komentar User
            </a>

            <!-- LIKES -->
            <a href="{{ route('admin.likes.index') }}"
               class="flex items-center p-3 rounded-lg transition
               {{ request()->routeIs('admin.likes.*') ? 'bg-green-600 text-black font-bold' : 'hover:bg-gray-800 text-gray-400' }}">
                <i class="fa-solid fa-heart mr-3 w-5"></i>
                Statistik Suka
            </a>

            <!-- LOGOUT -->
            <div class="pt-10 border-t border-gray-800 mt-5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center p-3 text-red-500 hover:bg-red-900/20 rounded-lg transition">
                        <i class="fa-solid fa-right-from-bracket mr-3 w-5"></i>
                        Keluar
                    </button>
                </form>
            </div>

        </nav>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto">
        <header class="bg-gray-900/50 backdrop-blur-md border-b border-gray-800 p-6 flex justify-between items-center sticky top-0 z-10">
            <h2 class="text-xl font-semibold">
                Selamat Datang, {{ Auth::user()->name }}
            </h2>
            <img
                src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=10b981&color=fff"
                class="w-10 h-10 rounded-full border border-gray-700"
            >
        </header>

        <div class="p-10">
            @yield('content')
        </div>
    </main>

</body>
</html>

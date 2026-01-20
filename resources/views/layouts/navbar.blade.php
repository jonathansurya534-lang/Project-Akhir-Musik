<nav class="navbar navbar-expand-lg sticky-top px-4 py-3" style="background-color: rgba(18, 18, 18, 0.8); backdrop-filter: blur(15px); z-index: 1000;">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-md-flex gap-2">
                <button class="btn btn-dark rounded-circle border-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #090909;" onclick="window.history.back()">
                    <i class="fas fa-chevron-left text-white small"></i>
                </button>
                <button class="btn btn-dark rounded-circle border-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #090909;" onclick="window.history.forward()">
                    <i class="fas fa-chevron-right text-white small"></i>
                </button>
            </div>

            <div class="position-relative ms-2">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                
                <input type="search" id="search-input" class="form-control rounded-pill border-0 ps-5 py-2 text-white shadow-none" 
                       style="background-color: #242424; width: 350px; font-size: 14px;" 
                       placeholder="Cari lagu atau artis..." autocomplete="off">
                
                <div id="search-results" class="position-absolute w-100 mt-2"></div>
            </div>
        </div>

        <div class="dropdown">
            <button class="btn btn-dark rounded-pill px-2 py-1 border-0 d-flex align-items-center gap-2 dropdown-toggle shadow-none" 
                    type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #000000;">
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                    <i class="fas fa-user text-white" style="font-size: 0.8rem;"></i>
                </div>
                <span class="text-white fw-bold small pe-1">{{ Auth::user()->name ?? 'Guest' }}</span>
            </button>
            
            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow border-secondary mt-2" style="background-color: #282828; min-width: 200px;">
                <li><a class="dropdown-item py-2 small fw-bold" href="{{ route('profile.edit') }}">Profil</a></li>
                
                @if(Auth::user() && Auth::user()->role === 'admin')
                    <li><a class="dropdown-item py-2 small fw-bold text-success" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                @endif
                
                <li><hr class="dropdown-divider border-secondary"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 small fw-bold text-danger">Keluar</button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</nav>
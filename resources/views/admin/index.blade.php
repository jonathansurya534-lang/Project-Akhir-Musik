@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="text-white fw-bold">Daftar Lagu</h2>
            <p class="text-secondary">Total koleksi: <span class="text-success fw-bold">{{ $songs->count() }} Lagu</span></p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('admin.upload') }}" class="btn btn-success rounded-pill px-4">
                <i class="fa-solid fa-plus me-2"></i> Upload Lagu
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-secondary p-3">
                <small class="text-secondary fw-bold">AUDIO FILES</small>
                <h4 class="text-white mb-0">{{ $songs->count() }}</h4>
            </div>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead class="text-secondary small text-uppercase" style="background-color: #1a1a1a;">
                        <tr>
                            <th class="ps-4 py-3">#</th>
                            <th class="py-3">Judul Lagu</th>
                            <th class="py-3">Artis & Album</th>
                            <th class="py-3">Durasi</th>
                            <th class="pe-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($songs as $index => $song)
                        <tr class="align-middle border-secondary">
                            <td class="ps-4 text-secondary">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-music text-dark"></i>
                                    </div>
                                    <div>
                                        <span class="d-block text-white fw-bold">{{ $song->title }}</span>
                                        <small class="text-muted">ID: #{{ $song->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-white small d-block">{{ $song->album->artist->name ?? 'No Artist' }}</span>
                                <span class="text-secondary ultra-small">{{ $song->album->title ?? 'Single' }}</span>
                            </td>
                            <td>
                                <span class="text-secondary small"><i class="fa-regular fa-clock me-1"></i> {{ $song->duration }}</span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-success border-secondary me-1" onclick="playPreview('{{ asset('storage/' . $song->file_path) }}')">
                                        <i class="fa-solid fa-play"></i>
                                    </button>
                                    
                                    <a href="{{ route('admin.songs.edit', $song->id) }}" class="btn btn-sm btn-outline-light border-secondary">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    
                                    <form action="{{ route('admin.songs.destroy', $song->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lagu ini permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-secondary ms-1">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fa-solid fa-compact-disc fa-spin fa-3x mb-3"></i>
                                <p>Belum ada lagu yang diunggah.</p>
                                <a href="{{ route('admin.upload') }}" class="btn btn-success btn-sm rounded-pill px-4">Upload Sekarang</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .ultra-small { font-size: 11px; }
    .table-hover tbody tr:hover {
        background-color: #282828 !important;
        cursor: default;
    }
    .btn-group .btn {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<script>
    function playPreview(url) {
        let audio = new Audio(url);
        audio.play();
        // Sederhana: Klik lagi untuk stop belum ada, ini hanya untuk tes file jalan
        alert('Memutar preview lagu...');
    }
</script>
@endsection
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold">Upload Lagu Baru</h2>
            <p class="text-secondary">Tambahkan file musik ke dalam koleksi Library</p>
        </div>
        <a href="{{ route('admin.songs') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="card-body p-4">
            <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-7">
                        <div class="mb-4">
                            <label class="text-secondary small fw-bold mb-2">Judul Lagu</label>
                            <input type="text" name="title" class="form-control bg-dark text-white border-secondary py-2 @error('title') is-invalid @enderror" 
                                   placeholder="Masukkan judul lagu..." value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="text-secondary small fw-bold mb-2">Pilih Album / Artis</label>
                            <select name="album_id" class="form-select bg-dark text-white border-secondary py-2 @error('album_id') is-invalid @enderror" required>
                                <option value="" selected disabled>Pilih Album...</option>
                                @foreach($albums as $album)
                                    <option value="{{ $album->id }}">{{ $album->title }} - ({{ $album->artist->name }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted mt-2 d-block">*Lagu akan otomatis terhubung ke profil artis pemilik album.</small>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="mb-4">
                            <label class="text-secondary small fw-bold mb-2">File Musik (MP3/WAV)</label>
                            <div class="upload-area border border-secondary rounded d-flex flex-column align-items-center justify-content-center p-5 bg-black" style="border-style: dashed !important; cursor: pointer;" id="drop-zone">
                                <i class="fa-solid fa-cloud-arrow-up fa-3x text-success mb-3"></i>
                                <p class="text-white small mb-1" id="file-name">Klik atau Seret file ke sini</p>
                                <p class="text-muted ultra-small">Maksimal 20MB</p>
                                <input type="file" name="music_file" id="music_file" class="d-none" accept="audio/*" required>
                            </div>
                            @error('music_file')
                                <small class="text-danger mt-2 d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success py-2 fw-bold rounded-pill shadow">
                                <i class="fa-solid fa-upload me-2"></i> Mulai Upload
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('music_file');
    const fileName = document.getElementById('file-name');

    dropZone.onclick = () => fileInput.click();

    fileInput.onchange = () => {
        if (fileInput.files.length > 0) {
            fileName.innerText = "Terpilih: " + fileInput.files[0].name;
            fileName.classList.add('text-success');
        }
    };
</script>

<style>
    .upload-area:hover {
        background-color: #1a1a1a !important;
        border-color: #1ed760 !important;
    }
    .ultra-small {
        font-size: 10px;
    }
    .form-select:focus {
        background-color: #2a2a2a;
        border-color: #1ed760;
        color: white;
        box-shadow: none;
    }
</style>
@endsection
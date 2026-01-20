@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold">Manajemen User</h2>
            <p class="text-secondary">Total Pengguna Terdaftar: <span class="text-success">{{ $users->total() }}</span></p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success text-white border-0">{{ session('success') }}</div>
    @endif

    <div class="card bg-dark border-secondary shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead class="text-secondary small text-uppercase" style="background-color: #1a1a1a;">
                        <tr>
                            <th class="ps-4 py-3">User</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">Role</th>
                            <th class="py-3">Tanggal Bergabung</th>
                            <th class="pe-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="align-middle border-secondary">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fa-solid fa-user text-dark"></i>
                                    </div>
                                    <span class="fw-bold text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger rounded-pill px-3">Admin</span>
                                @else
                                    <span class="badge bg-primary rounded-pill px-3">User</span>
                                @endif
                            </td>
                            <td class="text-secondary small">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="pe-4 text-end">
                                @if($user->id !== auth()->id()) {{-- Mencegah menghapus diri sendiri --}}
                                <div class="btn-group">
                                    <form action="#" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning border-secondary" title="Ubah Role">
                                            <i class="fa-solid fa-user-shield"></i>
                                        </button>
                                    </form>
                                    <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger border-secondary ms-1">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-muted small italic">Anda (Sesi Aktif)</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links() }}
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #282828 !important;
    }
    /* Memperbaiki warna pagination agar cocok dengan tema gelap */
    .pagination .page-link {
        background-color: #1a1a1a;
        border-color: #333;
        color: #1ed760;
    }
    .pagination .page-item.active .page-link {
        background-color: #1ed760;
        border-color: #1ed760;
        color: black;
    }
</style>
@endsection
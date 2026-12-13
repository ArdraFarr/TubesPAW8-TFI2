@extends('layouts.admin')

@section('title', 'Manajemen Admin — The Forest Island Purwokerto CMS')
@section('breadcrumb', 'Operasional › Manajemen Admin')

@push('styles')
<style>
    .users-card {
        background-color: #ffffff;
        border: 1px solid #e6ece8;
        border-radius: 1rem;
        overflow: hidden;
    }
    .search-box-wrap {
        position: relative;
        max-width: 340px;
        width: 100%;
    }
    .search-box-wrap .bi-search {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #7c8d83;
        font-size: 0.9rem;
    }
    .search-box-wrap input {
        padding-left: 2.35rem;
        border-radius: 10px;
        border: 1px solid #dce5df;
        font-size: 0.86rem;
    }
    .search-box-wrap input:focus {
        border-color: #25c26e;
        box-shadow: 0 0 0 0.2rem rgba(37, 194, 110, 0.12);
    }
    .table-users thead th {
        background-color: #f8faf9;
        color: #6b7d72;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        border-bottom: 1px solid #e6ece8;
        padding: 0.9rem 1.25rem;
    }
    .table-users tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #eef3f0;
        font-size: 0.88rem;
    }
    .avatar-initial {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .avatar-super {
        background-color: #cdeed9;
        color: #14422c;
    }
    .avatar-konten {
        background-color: #edf1ef;
        color: #3f5247;
    }
    .badge-role-super {
        background-color: #c6f3d7;
        color: #14532d;
        font-weight: 600;
        font-size: 0.76rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
    }
    .badge-role-konten {
        background-color: #edf1ef;
        color: #4b5d53;
        font-weight: 600;
        font-size: 0.76rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
    }
    .page-btn {
        border: 1px solid #dce5df;
        background-color: #ffffff;
        color: #3f5247;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        text-decoration: none;
    }
    .page-btn:hover {
        background-color: #f1f6f3;
        color: #14422c;
    }
    .page-btn.active {
        background-color: #14422c;
        border-color: #14422c;
        color: #ffffff;
    }
    .page-btn.disabled {
        opacity: 0.5;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="color: #14422c;">Manajemen Admin</h3>
        <p class="text-muted small mb-0">
            Kelola akun administrator internal dan registrasi admin baru The Forest Island Purwokerto.
        </p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-forest-dark px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i> Registrasi Admin Baru
    </a>
</div>

<div class="users-card shadow-sm">
    <!-- Toolbar Pencarian & Total Akun -->
    <div class="p-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom">
        <form action="{{ route('admin.users.index') }}" method="GET" class="search-box-wrap d-flex gap-2">
            <div class="position-relative flex-grow-1">
                <i class="bi bi-search"></i>
                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ $search }}"
                       placeholder="Cari nama atau email admin...">
            </div>
            @if ($search !== '')
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border btn-sm px-2 d-flex align-items-center" title="Reset pencarian">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>

        <div class="small text-muted d-flex align-items-center gap-2">
            <span>Total Akun:</span>
            <span class="badge rounded-pill bg-light text-dark border px-2 py-1">{{ $totalUsers }}</span>
        </div>
    </div>

    <!-- Tabel Daftar Admin -->
    <div class="table-responsive">
        <table class="table table-users mb-0">
            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Email / Username</th>
                    <th>Peran</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $adminUser)
                    @php
                        $parts = preg_split('/\s+/', trim($adminUser->name));
                        $initial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                        $isSuper = $adminUser->role === 'Super Admin';
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="avatar-initial {{ $isSuper ? 'avatar-super' : 'avatar-konten' }}">
                                    {{ $initial }}
                                </span>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $adminUser->name }}</div>
                                    @if (auth()->id() === $adminUser->id)
                                        <span class="text-success" style="font-size: 0.72rem;">(Akun Anda)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-muted">{{ $adminUser->email }}</td>
                        <td>
                            <span class="{{ $isSuper ? 'badge-role-super' : 'badge-role-konten' }}">
                                {{ $adminUser->role }}
                            </span>
                        </td>
                        <td class="text-muted">
                            {{ $adminUser->created_at ? $adminUser->created_at->format('d M Y') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-2">
                                @if (Route::has('admin.users.edit'))
                                    <a href="{{ route('admin.users.edit', $adminUser) }}"
                                       class="btn btn-link text-secondary p-1"
                                       title="Edit Data Admin">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endif

                                @if (Route::has('admin.users.destroy'))
                                    @if (auth()->id() !== $adminUser->id)
                                        <form action="{{ route('admin.users.destroy', $adminUser) }}"
                                              method="POST"
                                              class="d-inline m-0"
                                              onsubmit="return confirm('Yakin ingin menghapus akun {{ $adminUser->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-1" title="Hapus Admin">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-link text-muted p-1 opacity-25" disabled title="Tidak dapat menghapus akun sendiri">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada akun admin yang cocok dengan pencarian Anda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer Pagination -->
    <div class="p-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2 bg-white">
        <div class="small text-muted">
            @if ($users->total() > 0)
                Menampilkan <strong>{{ $users->firstItem() }}–{{ $users->lastItem() }}</strong> dari <strong>{{ $users->total() }}</strong> admin
            @else
                Menampilkan 0 admin
            @endif
        </div>

        <div class="d-flex align-items-center gap-1">
            <a href="{{ $users->previousPageUrl() ?? '#' }}"
               class="page-btn {{ $users->onFirstPage() ? 'disabled' : '' }}">
                Sebelumnya
            </a>

            @for ($page = 1; $page <= $users->lastPage(); $page++)
                <a href="{{ $users->url($page) }}"
                   class="page-btn {{ $page === $users->currentPage() ? 'active' : '' }}">
                    {{ $page }}
                </a>
            @endfor

            <a href="{{ $users->nextPageUrl() ?? '#' }}"
               class="page-btn {{ $users->hasMorePages() ? '' : 'disabled' }}">
                Berikutnya
            </a>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('title', 'Kelola Pelanggan')
@section('page-title', 'Kelola Pelanggan')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="fw-bold mb-1">Daftar Pelanggan Terdaftar</h5>
        <p class="text-muted small mb-0">Kelola data akun pelanggan, kontak, alamat penjemputan, dan status keaktifan.</p>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Username</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Bergabung</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                         style="width: 36px; height: 36px; background: #e9537b; font-size: 0.9rem;">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $item->name }}</span>
                                </div>
                            </td>
                           <td class="text-muted">{{ $item->username ? '@' . $item->username : '-' }}</td>
                            <td>
                                <div>{{ $item->email }}</div>
                                <small class="text-muted">{{ $item->no_hp ?? '-' }}</small>
                            </td>
                            <td class="text-muted small" style="max-width: 240px;">
                                {{ \Illuminate\Support\Str::limit($item->alamat ?? '-', 60) }}
                            </td>
                            <td class="small text-muted">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                            </td>
                            <td>
                                @if(($item->status ?? 'aktif') === 'aktif')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.pelanggan.toggleStatus', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning rounded-3 me-1"
                                            title="{{ ($item->status ?? 'aktif') === 'aktif' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        <i class="bi {{ ($item->status ?? 'aktif') === 'aktif' ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.pelanggan.destroy', $item->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun pelanggan {{ $item->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Pelanggan">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">Belum ada pelanggan yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

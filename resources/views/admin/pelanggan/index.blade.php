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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Gagal memperbarui data:</strong>
        <ul class="mb-0 mt-1 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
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
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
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
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-3 me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPelangganModal{{ $item->id }}"
                                        title="Edit Data Pelanggan">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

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

                        <!-- Modal Edit Pelanggan -->
                        <div class="modal fade" id="editPelangganModal{{ $item->id }}" tabindex="-1" aria-labelledby="editPelangganLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form action="{{ route('admin.pelanggan.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0 px-4 pt-4">
                                            <h5 class="modal-title fw-bold" id="editPelangganLabel{{ $item->id }}">
                                                <i class="bi bi-pencil-square me-2" style="color: #e9537b;"></i>Edit Data Pelanggan
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4 py-3">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                                <input type="text" name="name" class="form-control rounded-3" value="{{ $item->name }}" required>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold">Username</label>
                                                    <input type="text" name="username" class="form-control rounded-3" value="{{ $item->username }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                                                    <input type="text" name="no_hp" class="form-control rounded-3" value="{{ $item->no_hp }}" placeholder="08xxxxxxxxxx">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Email</label>
                                                <input type="email" name="email" class="form-control rounded-3" value="{{ $item->email }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Alamat Penjemputan</label>
                                                <textarea name="alamat" class="form-control rounded-3" rows="2" placeholder="Masukkan alamat lengkap...">{{ $item->alamat }}</textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Status Akun</label>
                                                <select name="status" class="form-select rounded-3" required>
                                                    <option value="aktif" {{ ($item->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                    <option value="nonaktif" {{ ($item->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 px-4 pb-4 pt-2">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn text-white rounded-pill px-4 fw-semibold border-0" style="background-color: #e9537b;">
                                                <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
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
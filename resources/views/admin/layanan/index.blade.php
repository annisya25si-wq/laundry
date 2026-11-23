@extends('layouts.admin')

@section('title', 'Kelola Layanan')
@section('page-title', 'Kelola Layanan')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Layanan Laundry</h5>
            <p class="text-muted small mb-0">Atur jenis layanan, harga, satuan hitung, dan foto layanan untuk pelanggan.</p>
        </div>
        <button type="button" class="btn btn-admin-pink px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahLayanan">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </button>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">Foto</th>
                        <th>Nama Layanan</th>
                        <th>Harga / Satuan</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($layanans as $item)
                        <tr>
                            <td>
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_layanan }}"
                                         class="rounded-3 object-fit-cover border" style="width: 52px; height: 52px;">
                                @else
                                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted"
                                         style="width: 52px; height: 52px;">
                                        <i class="bi bi-image fs-5"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama_layanan }}</td>
                            <td>
                                <span class="fw-bold text-admin-pink">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span class="text-muted small">/ {{ $item->satuan }}</span>
                            </td>
                            <td class="text-muted small" style="max-width: 260px;">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi ?? '-', 70) }}
                            </td>
                            <td>
                                @if($item->status === 'aktif')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 me-1"
                                        data-bs-toggle="modal" data-bs-target="#modalEditLayanan{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus layanan {{ $item->nama_layanan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Layanan -->
                        <div class="modal fade" id="modalEditLayanan{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form action="{{ route('admin.layanan.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold">Edit Layanan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Layanan</label>
                                                <input type="text" name="nama_layanan" class="form-control" value="{{ $item->nama_layanan }}" required>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-7">
                                                    <label class="form-label fw-semibold">Harga (Rp)</label>
                                                    <input type="number" name="harga" class="form-control" value="{{ (int) $item->harga }}" min="0" required>
                                                </div>
                                                <div class="col-5">
                                                    <label class="form-label fw-semibold">Satuan</label>
                                                    <select name="satuan" class="form-select" required>
                                                        <option value="kg" {{ $item->satuan == 'kg' ? 'selected' : '' }}>kg</option>
                                                        <option value="pcs" {{ $item->satuan == 'pcs' ? 'selected' : '' }}>pcs</option>
                                                        <option value="pasang" {{ $item->satuan == 'pasang' ? 'selected' : '' }}>pasang</option>
                                                        <option value="meter" {{ $item->satuan == 'meter' ? 'selected' : '' }}>meter</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="aktif" {{ $item->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                    <option value="nonaktif" {{ $item->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="2">{{ $item->deskripsi }}</textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold">Ganti Foto Layanan (Opsional)</label>
                                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                                <small class="text-muted">Format JPG, PNG, WebP. Maksimal 2 MB.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pb-4 px-4">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-admin-pink px-4 rounded-3">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">Belum ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Layanan -->
<div class="modal fade" id="modalTambahLayanan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Tambah Layanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Komplit Express" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-7">
                            <label class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="8000" min="0" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select name="satuan" class="form-select" required>
                                <option value="kg">kg</option>
                                <option value="pcs">pcs</option>
                                <option value="pasang">pasang</option>
                                <option value="meter">meter</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="aktif" selected>Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan singkat layanan..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Foto Layanan</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format JPG, PNG, WebP. Maksimal 2 MB.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-admin-pink px-4 rounded-3">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
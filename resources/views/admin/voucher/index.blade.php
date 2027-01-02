@extends('layouts.admin')

@section('title', 'Kelola Voucher')
@section('page-title', 'Kelola Voucher')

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
            <h5 class="fw-bold mb-1">Daftar Voucher Promo</h5>
            <p class="text-muted small mb-0">Kelola kode promo, besaran diskon, minimal berat/transaksi, syarat pelanggan, layanan/hari, dan kuota pemakaian.</p>
        </div>
        <button type="button" class="btn btn-admin-pink px-4 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#modalTambahVoucher">
            <i class="bi bi-plus-lg me-1"></i> Tambah Voucher
        </button>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Voucher</th>
                        <th>Potongan Diskon</th>
                        <th>Min. Berat</th>
                        <th>Syarat Khusus</th>
                        <th>Kuota</th>
                        <th>Berlaku Sampai</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $item)
                        @php
                            $expired = \Carbon\Carbon::parse($item->tanggal_berakhir)->isPast();
                        @endphp
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border fw-bold px-3 py-2" style="letter-spacing: 0.5px;">
                                    <i class="bi bi-ticket-perforated-fill text-admin-pink me-1"></i> {{ $item->kode_voucher }}
                                </span>
                            </td>
                            <td class="fw-bold text-admin-pink">
                                @if($item->tipe_diskon === 'persen')
                                    {{ (int) $item->nilai_diskon }}%
                                    <div class="text-muted fw-normal" style="font-size: 11px;">Maks. Rp 20.000</div>
                                @else
                                    Rp {{ number_format($item->nilai_diskon, 0, ',', '.') }}
                                @endif
                            </td>
                            <td>
                                @if($item->min_berat > 0)
                                    {{ rtrim(rtrim(number_format($item->min_berat, 2, '.', ''), '0'), '.') }} kg
                                @else
                                    <span class="text-muted small">Bebas</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @if($item->layanan)
                                        <span class="badge rounded-pill px-2 py-1" style="width: fit-content; background-color: #E0F2FE; color: #0369A1;">
                                            <i class="bi bi-tag-fill me-1"></i> {{ $item->layanan->nama_layanan }}
                                        </span>
                                    @else
                                        <span class="text-muted small">Semua Layanan</span>
                                    @endif

                                    @if($item->hari_berlaku)
                                        <span class="badge rounded-pill px-2 py-1" style="width: fit-content; background-color: #FEF3C7; color: #B45309;">
                                            <i class="bi bi-calendar-event me-1"></i> {{ ucwords(str_replace(',', ', ', $item->hari_berlaku)) }}
                                        </span>
                                    @endif

                                    @if($item->min_transaksi)
                                        <span class="badge rounded-pill px-2 py-1" style="width: fit-content; background-color: #ECFDF5; color: #047857;">
                                            <i class="bi bi-cash-stack me-1"></i> Min. Rp {{ number_format($item->min_transaksi, 0, ',', '.') }}
                                        </span>
                                    @endif

                                    @if($item->khusus_pelanggan_baru)
                                        <span class="badge rounded-pill px-2 py-1" style="width: fit-content; background-color: #F3E8FF; color: #7E22CE;">
                                            <i class="bi bi-person-plus-fill me-1"></i> Pelanggan Baru
                                        </span>
                                    @endif

                                    @if($item->min_transaksi_selesai)
                                        <span class="badge rounded-pill px-2 py-1" style="width: fit-content; background-color: #FCE7F3; color: #BE185D;">
                                            <i class="bi bi-award-fill me-1"></i> Min. {{ $item->min_transaksi_selesai }}x Selesai
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $item->kuota_terpakai }}</span> / {{ $item->kuota }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_berakhir)->format('d M Y') }}
                                @if($expired)
                                    <span class="badge bg-danger-subtle text-danger ms-1">Kedaluwarsa</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'aktif' && !$expired)
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-3 me-1"
                                        data-bs-toggle="modal" data-bs-target="#modalEditVoucher{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <form action="{{ route('admin.voucher.destroy', $item->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus voucher {{ $item->kode_voucher }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Voucher -->
                        <div class="modal fade" id="modalEditVoucher{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form action="{{ route('admin.voucher.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold">Edit Voucher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kode Voucher</label>
                                                <input type="text" name="kode_voucher" class="form-control text-uppercase" value="{{ $item->kode_voucher }}" required>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-5">
                                                    <label class="form-label fw-semibold">Tipe Diskon</label>
                                                    <select name="tipe_diskon" class="form-select" required>
                                                        <option value="persen" {{ $item->tipe_diskon == 'persen' ? 'selected' : '' }}>Persen (%)</option>
                                                        <option value="nominal" {{ $item->tipe_diskon == 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                                                    </select>
                                                </div>
                                                <div class="col-7">
                                                    <label class="form-label fw-semibold">Nilai Diskon</label>
                                                    <input type="number" name="nilai_diskon" class="form-control" value="{{ (int) $item->nilai_diskon }}" min="1" required>
                                                </div>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Minimal Berat (kg)</label>
                                                    <input type="number" step="0.1" name="min_berat" class="form-control" value="{{ $item->min_berat }}" min="0">
                                                    <div class="form-text" style="font-size: 11px;">Isi 0 jika tanpa minimal berat.</div>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Kuota Pemakaian</label>
                                                    <input type="number" name="kuota" class="form-control" value="{{ $item->kuota }}" min="1" required>
                                                </div>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Min. Transaksi (Rp) <span class="text-muted fw-normal small">(Opsional)</span></label>
                                                    <input type="number" name="min_transaksi" class="form-control" value="{{ $item->min_transaksi }}" min="0" placeholder="Contoh: 50000">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Min. Selesai (x) <span class="text-muted fw-normal small">(Opsional)</span></label>
                                                    <input type="number" name="min_transaksi_selesai" class="form-control" value="{{ $item->min_transaksi_selesai }}" min="0" placeholder="Contoh: 5">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="khusus_pelanggan_baru" value="1" id="pelangganBaruEdit{{ $item->id }}" {{ $item->khusus_pelanggan_baru ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-semibold" for="pelangganBaruEdit{{ $item->id }}">
                                                        Khusus Pelanggan Baru (Transaksi Pertama)
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="row g-3 mb-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Khusus Layanan <span class="text-muted fw-normal small">(Opsional)</span></label>
                                                    <select name="layanan_id" class="form-select">
                                                        <option value="">Semua Layanan</option>
                                                        @foreach($layanans as $layanan)
                                                            <option value="{{ $layanan->id }}" {{ $item->layanan_id == $layanan->id ? 'selected' : '' }}>
                                                                {{ $layanan->nama_layanan }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Hari Berlaku <span class="text-muted fw-normal small">(Opsional)</span></label>
                                                    <input type="text" name="hari_berlaku" class="form-control" value="{{ $item->hari_berlaku }}" placeholder="senin,selasa,rabu">
                                                    <div class="form-text" style="font-size: 11px;">Kosongkan jika setiap hari.</div>
                                                </div>
                                            </div>
                                            <div class="row g-3 mb-2">
                                                <div class="col-7">
                                                    <label class="form-label fw-semibold">Tanggal Berakhir</label>
                                                    <input type="date" name="tanggal_berakhir" class="form-control" value="{{ \Carbon\Carbon::parse($item->tanggal_berakhir)->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="col-5">
                                                    <label class="form-label fw-semibold">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="aktif" {{ $item->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="nonaktif" {{ $item->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                                    </select>
                                                </div>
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
                            <td colspan="8" class="text-center text-muted py-5">Belum ada voucher promo yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Voucher -->
<div class="modal fade" id="modalTambahVoucher" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.voucher.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Tambah Voucher Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Voucher</label>
                        <input type="text" name="kode_voucher" class="form-control text-uppercase" placeholder="Contoh: ECLATHEMAT20" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-5">
                            <label class="form-label fw-semibold">Tipe Diskon</label>
                            <select name="tipe_diskon" class="form-select" required>
                                <option value="persen">Persen (%)</option>
                                <option value="nominal">Nominal (Rp)</option>
                            </select>
                        </div>
                        <div class="col-7">
                            <label class="form-label fw-semibold">Nilai Diskon</label>
                            <input type="number" name="nilai_diskon" class="form-control" placeholder="Contoh: 20 atau 5000" min="1" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Minimal Berat (kg)</label>
                            <input type="number" step="0.1" name="min_berat" class="form-control" value="0" min="0">
                            <div class="form-text" style="font-size: 11px;">Isi 0 jika tanpa minimal berat.</div>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Kuota Pemakaian</label>
                            <input type="number" name="kuota" class="form-control" value="50" min="1" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Min. Transaksi (Rp) <span class="text-muted fw-normal small">(Opsional)</span></label>
                            <input type="number" name="min_transaksi" class="form-control" min="0" placeholder="Contoh: 50000">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Min. Selesai (x) <span class="text-muted fw-normal small">(Opsional)</span></label>
                            <input type="number" name="min_transaksi_selesai" class="form-control" min="0" placeholder="Contoh: 5">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="khusus_pelanggan_baru" value="1" id="pelangganBaruTambah">
                            <label class="form-check-label fw-semibold" for="pelangganBaruTambah">
                                Khusus Pelanggan Baru (Transaksi Pertama)
                            </label>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Khusus Layanan <span class="text-muted fw-normal small">(Opsional)</span></label>
                            <select name="layanan_id" class="form-select">
                                <option value="">Semua Layanan</option>
                                @foreach($layanans as $layanan)
                                    <option value="{{ $layanan->id }}">{{ $layanan->nama_layanan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Hari Berlaku <span class="text-muted fw-normal small">(Opsional)</span></label>
                            <input type="text" name="hari_berlaku" class="form-control" placeholder="senin,selasa,rabu">
                            <div class="form-text" style="font-size: 11px;">Kosongkan jika setiap hari.</div>
                        </div>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-7">
                            <label class="form-label fw-semibold">Tanggal Berakhir</label>
                            <input type="date" name="tanggal_berakhir" class="form-control" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" selected>Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-admin-pink px-4 rounded-3">Simpan Voucher</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
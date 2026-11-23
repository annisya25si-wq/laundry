@extends('layouts.admin')

@section('title', 'Laporan Transaksi')
@section('page-title', 'Laporan Pendapatan & Transaksi')

@section('content')
<style>
    @media print {
        .sidebar-wrapper, #sidebar, header, .no-print {
            display: none !important;
        }
        #main {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
        }
    }
</style>

<!-- Filter Periode & Tombol Cetak -->
<div class="card border-0 shadow-sm rounded-4 mb-4 no-print">
    <div class="card-body p-4">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control rounded-3" value="{{ $tanggalMulai }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" class="form-control rounded-3" value="{{ $tanggalAkhir }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-admin-pink px-4 rounded-3 flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Tampilkan
                </button>
                <button type="button" onclick="window.print()" class="btn btn-outline-dark px-3 rounded-3">
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Kartu Ringkasan -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <span class="text-muted small d-block mb-1">Pendapatan Lunas</span>
                <h4 class="fw-bold text-admin-pink mb-0">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <span class="text-muted small d-block mb-1">Total Pesanan</span>
                <h4 class="fw-bold mb-0">{{ $totalPesanan }} <small class="text-muted fs-6 fw-normal">order</small></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <span class="text-muted small d-block mb-1">Pesanan Selesai</span>
                <h4 class="fw-bold text-success mb-0">{{ $pesananSelesai }} <small class="text-muted fs-6 fw-normal">order</small></h4>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <span class="text-muted small d-block mb-1">Total Potongan Voucher</span>
                <h4 class="fw-bold text-secondary mb-0">
                    Rp {{ number_format($totalDiskon, 0, ',', '.') }}
                </h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail Laporan -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Rincian Transaksi Laundry</h5>
            <p class="text-muted small mb-0">
                Periode: <strong>{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</strong> s/d
                <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>
            </p>
        </div>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Subtotal</th>
                        <th>Diskon</th>
                        <th>Total Akhir</th>
                        <th>Pembayaran</th>
                        <th class="text-center">Status Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $item)
                        <tr>
                            <td class="fw-bold">#{{ $item->kode_pesanan }}</td>
                            <td class="small text-muted">
                                {{ ($item->tanggal_pesan ?? $item->created_at)->format('d M Y') }}
                            </td>
                            <td class="fw-semibold">{{ $item->user->name ?? 'Pelanggan' }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            <td class="text-muted">
                                {{ $item->diskon > 0 ? '- Rp ' . number_format($item->diskon, 0, ',', '.') : '-' }}
                            </td>
                            <td class="fw-bold text-admin-pink">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>
                            <td>
                                @php $statusBayar = optional($item->pembayaran)->status_pembayaran; @endphp
                                @if($statusBayar === 'lunas')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Lunas</span>
                                @elseif($statusBayar === 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">Ditolak</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border text-capitalize px-3 py-2 rounded-pill">
                                    {{ str_replace('_', ' ', $item->status_pesanan) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                Tidak ada data transaksi pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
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
        /* Mode cetak baris terpilih saja */
        body.print-selected-only tbody tr.laporan-row:not(.is-selected) {
            display: none !important;
        }
        /* Mode cetak modal invoice satuan */
        body.print-invoice-mode * {
            visibility: hidden;
        }
        body.print-invoice-mode .modal.show,
        body.print-invoice-mode .modal.show .print-area,
        body.print-invoice-mode .modal.show .print-area * {
            visibility: visible;
        }
        body.print-invoice-mode .modal.show {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }
        body.print-invoice-mode .modal.show .modal-dialog {
            max-width: 100% !important;
            margin: 0 !important;
        }
        body.print-invoice-mode .modal.show .modal-content {
            border: none !important;
            box-shadow: none !important;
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
                <button type="button" onclick="cetakLaporan()" id="btnCetakLaporan" class="btn btn-outline-dark px-3 rounded-3">
                    <i class="bi bi-printer me-1"></i> <span id="labelCetak">Cetak</span>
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
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Rincian Transaksi Laundry</h5>
            <p class="text-muted small mb-0">
                Periode: <strong>{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }}</strong> s/d
                <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>
            </p>
        </div>
        <div class="no-print">
            <small class="text-muted" id="infoPilihan">Centang kode pesanan untuk mencetak data tertentu saja.</small>
        </div>
    </div>
    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="no-print" style="width: 40px;">
                            <input type="checkbox" class="form-check-input" id="checkAll" title="Pilih Semua">
                        </th>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Subtotal</th>
                        <th>Diskon</th>
                        <th>Total Akhir</th>
                        <th>Pembayaran</th>
                        <th class="text-center">Status Pesanan</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $item)
                        @php
                            $subtotalAsli = $item->subtotal > 0
                                ? $item->subtotal
                                : ($item->detailPesanan->sum('subtotal') > 0
                                    ? $item->detailPesanan->sum('subtotal')
                                    : ($item->total_harga + $item->diskon));
                        @endphp
                        <tr class="laporan-row" id="row-{{ $item->id }}">
                            <td class="no-print">
                                <input type="checkbox" class="form-check-input row-check" value="{{ $item->id }}">
                            </td>
                            <td class="fw-bold">#{{ $item->kode_pesanan }}</td>
                            <td class="small text-muted">
                                {{ ($item->tanggal_pesan ?? $item->created_at)->format('d M Y') }}
                            </td>
                            <td class="fw-semibold">{{ $item->user->name ?? 'Pelanggan' }}</td>
                            <td>Rp {{ number_format($subtotalAsli, 0, ',', '.') }}</td>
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
                            <td class="text-center no-print">
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#strukModal{{ $item->id }}"
                                        title="Lihat & Cetak Invoice">
                                    <i class="bi bi-receipt me-1"></i> Invoice
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">
                                Tidak ada data transaksi pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Invoice Satuan per Pesanan -->
@foreach($pesanans as $item)
    @php
        $subtotalNota = $item->subtotal > 0
            ? $item->subtotal
            : ($item->detailPesanan->sum('subtotal') > 0
                ? $item->detailPesanan->sum('subtotal')
                : ($item->total_harga + $item->diskon));
    @endphp
    <div class="modal fade" id="strukModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                <div class="modal-header border-0 px-4 py-3 no-print" style="background-color: #1e2235;">
                    <h5 class="modal-title text-white fw-bold mb-0">
                        <i class="bi bi-receipt-cutoff me-2"></i>Invoice Pesanan #{{ $item->kode_pesanan }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4 p-md-5 print-area">
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
                        <div>
                            <h3 class="fw-bold mb-1" style="color: #e83e8c;">Éclat Laundry</h3>
                            <p class="text-muted small mb-0">Invoice Resmi Transaksi Laundry</p>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-dark">#{{ $item->kode_pesanan }}</div>
                            <div class="text-muted small">
                                {{ ($item->tanggal_pesan ?? $item->created_at)->format('d M Y, H:i') }} WIB
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4 small">
                        <div class="col-6">
                            <div class="text-muted mb-1">PELANGGAN:</div>
                            <div class="fw-bold text-dark fs-6">{{ $item->user->name ?? 'Pelanggan' }}</div>
                            <div class="text-muted">{{ $item->user->email ?? '-' }}</div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="text-muted mb-1">STATUS PESANAN:</div>
                            <span class="badge bg-light text-dark border text-capitalize px-3 py-1 rounded-pill">
                                {{ str_replace('_', ' ', $item->status_pesanan) }}
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th>Layanan</th>
                                    <th class="text-center" style="width: 120px;">Qty / Berat</th>
                                    <th class="text-end" style="width: 150px;">Harga Satuan</th>
                                    <th class="text-end" style="width: 150px;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($item->detailPesanan as $detail)
                                    @php
                                        $qty = $detail->berat ?? $detail->jumlah ?? 1;
                                        $satuan = $detail->layanan->satuan ?? 'kg';
                                        $hargaSatuan = $detail->layanan->harga ?? $detail->layanan->harga_per_kg ?? ($qty > 0 ? $detail->subtotal / $qty : 0);
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $detail->layanan->nama_layanan ?? 'Layanan Laundry' }}</td>
                                        <td class="text-center">{{ $qty }} {{ $satuan }}</td>
                                        <td class="text-end">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal ?? ($qty * $hargaSatuan), 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Tidak ada rincian layanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($subtotalNota, 0, ',', '.') }}</td>
                                </tr>
                                @if($item->diskon > 0)
                                    <tr>
                                        <td class="text-muted">Diskon Voucher</td>
                                        <td class="text-end text-success fw-semibold">- Rp {{ number_format($item->diskon, 0, ',', '.') }}</td>
                                    </tr>
                                @endif
                                <tr class="border-top">
                                    <td class="fw-bold fs-5 pt-2">Total Akhir</td>
                                    <td class="text-end fw-bold fs-5 pt-2" style="color: #e83e8c;">
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light px-4 py-3 no-print">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn text-white rounded-pill px-4 fw-semibold"
                            style="background-color: #e83e8c;"
                            onclick="cetakInvoiceSatuan()">
                        <i class="bi bi-printer me-1"></i> Cetak Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    const checkAll = document.getElementById('checkAll');
    const rowChecks = document.querySelectorAll('.row-check');
    const labelCetak = document.getElementById('labelCetak');
    const infoPilihan = document.getElementById('infoPilihan');

    function updateStatusPilihan() {
        const checked = document.querySelectorAll('.row-check:checked');
        const count = checked.length;

        rowChecks.forEach(cb => {
            const row = document.getElementById('row-' + cb.value);
            if (row) {
                row.classList.toggle('is-selected', cb.checked);
            }
        });

        if (count > 0) {
            labelCetak.textContent = `Cetak Terpilih (${count})`;
            infoPilihan.textContent = `${count} transaksi dipilih untuk dicetak.`;
        } else {
            labelCetak.textContent = 'Cetak';
            infoPilihan.textContent = 'Centang kode pesanan untuk mencetak data tertentu saja.';
        }

        if (checkAll) {
            checkAll.checked = rowChecks.length > 0 && count === rowChecks.length;
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            rowChecks.forEach(cb => cb.checked = this.checked);
            updateStatusPilihan();
        });
    }

    rowChecks.forEach(cb => {
        cb.addEventListener('change', updateStatusPilihan);
    });

    function cetakLaporan() {
        const count = document.querySelectorAll('.row-check:checked').length;
        document.body.classList.remove('print-invoice-mode');
        if (count > 0) {
            document.body.classList.add('print-selected-only');
        } else {
            document.body.classList.remove('print-selected-only');
        }
        window.print();
        setTimeout(() => {
            document.body.classList.remove('print-selected-only');
        }, 500);
    }

    function cetakInvoiceSatuan() {
        document.body.classList.remove('print-selected-only');
        document.body.classList.add('print-invoice-mode');
        window.print();
        setTimeout(() => {
            document.body.classList.remove('print-invoice-mode');
        }, 500);
    }
</script>
@endsection
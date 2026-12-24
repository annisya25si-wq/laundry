@extends('layouts.pelanggan')
@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Riwayat Transaksi Selesai</h3>
        <p class="text-muted mb-0">Arsip pesanan laundry Anda yang telah selesai beserta invoice resmi.</p>
    </div>

    <div class="card-pink p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th>Kode Pesanan</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $riwayat)
                        <tr>
                            <td>
                                <span class="badge bg-pink-soft text-pink px-3 py-2 fw-bold">
                                    {{ $riwayat->kode_pesanan ?? '#' . $riwayat->id }}
                                </span>
                                <div class="small text-muted mt-1 fw-medium">
                                    @foreach($riwayat->detailPesanan as $detail)
                                        {{ $detail->layanan->nama_layanan ?? 'Layanan' }} ({{ $detail->berat ?? $detail->jumlah }} {{ $detail->layanan->satuan ?? 'kg' }})@if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-muted small">
                                <i class="bi bi-calendar-check text-success me-1"></i>
                                {{ ($riwayat->updated_at ?? $riwayat->created_at)->format('d M Y, H:i') }}
                            </td>
                            <td class="fw-bold text-dark">
                                Rp {{ number_format($riwayat->total_harga ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success">
                                    Selesai
                                </span>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm rounded-pill px-3 fw-semibold"
                                        style="background-color: #fde8ef; color: #e83e8c; border: 1px solid #f7c1d4;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#invoiceModal{{ $riwayat->id }}">
                                    <i class="bi bi-receipt me-1"></i> Invoice
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada riwayat cucian yang selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Invoice untuk Setiap Riwayat --}}
    @foreach($riwayats as $riwayat)
        @php
            $subtotalInvoice = $riwayat->detailPesanan->sum('subtotal');
            if ($subtotalInvoice <= 0) {
                $subtotalInvoice = ($riwayat->total_harga ?? 0) + ($riwayat->diskon ?? 0);
            }
        @endphp
        <div class="modal fade" id="invoiceModal{{ $riwayat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow overflow-hidden">
                    {{-- Header Modal (Tidak ikut tercetak) --}}
                    <div class="modal-header border-0 px-4 py-3 no-print" style="background-color: #fde8ef;">
                        <h5 class="modal-title fw-bold mb-0" style="color: #e83e8c;">
                            <i class="bi bi-receipt-cutoff me-2"></i>Invoice Pesanan
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    {{-- Area Nota yang Siap Dicetak --}}
                    <div class="modal-body p-4 p-md-5 print-area" id="printInvoice{{ $riwayat->id }}">
                        {{-- Kop Nota --}}
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                            <div>
                                <h3 class="fw-bold mb-1" style="color: #e83e8c;">
                                    <i class="bi bi-stars me-1"></i>Éclat Laundry
                                </h3>
                                <p class="text-muted small mb-0">Layanan Laundry Bersih, Wangi & Profesional</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-2 d-inline-block">
                                    SELESAI
                                </span>
                                <div class="fw-bold text-dark">{{ $riwayat->kode_pesanan ?? '#' . $riwayat->id }}</div>
                                <div class="text-muted small">
                                    Selesai: {{ ($riwayat->updated_at ?? $riwayat->created_at)->format('d M Y, H:i') }} WIB
                                </div>
                            </div>
                        </div>

                        {{-- Info Pelanggan --}}
                        <div class="row mb-4 small">
                            <div class="col-6">
                                <div class="text-muted mb-1">DITAGIHKAN KEPADA:</div>
                                <div class="fw-bold text-dark fs-6">{{ Auth::user()->name ?? 'Pelanggan' }}</div>
                                <div class="text-muted">{{ Auth::user()->email ?? '-' }}</div>
                            </div>
                            <div class="col-6 text-end">
                                <div class="text-muted mb-1">TANGGAL PESAN:</div>
                                <div class="fw-semibold text-dark">
                                    {{ ($riwayat->tanggal_pesan ?? $riwayat->created_at)->format('d M Y, H:i') }} WIB
                                </div>
                                @if(!empty($riwayat->catatan))
                                    <div class="text-muted mt-2">Catatan: <em>{{ $riwayat->catatan }}</em></div>
                                @endif
                            </div>
                        </div>

                        {{-- Tabel Rincian Layanan --}}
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
                                    @foreach($riwayat->detailPesanan as $detail)
                                        @php
                                            $qty = $detail->berat ?? $detail->jumlah ?? 1;
                                            $satuan = $detail->layanan->satuan ?? 'kg';
                                            $hargaSatuan = $detail->layanan->harga ?? $detail->layanan->harga_per_kg ?? ($qty > 0 ? $detail->subtotal / $qty : 0);
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold text-dark">
                                                {{ $detail->layanan->nama_layanan ?? 'Layanan Laundry' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $qty }} {{ $satuan }}
                                            </td>
                                            <td class="text-end">
                                                Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end fw-semibold">
                                                Rp {{ number_format($detail->subtotal ?? ($qty * $hargaSatuan), 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Ringkasan Total --}}
                        <div class="row justify-content-end">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted">Subtotal</td>
                                        <td class="text-end fw-semibold">
                                            Rp {{ number_format($subtotalInvoice, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @if(($riwayat->diskon ?? 0) > 0)
                                        <tr>
                                            <td class="text-muted">
                                                Diskon Voucher {{ $riwayat->voucher ? '(' . $riwayat->voucher->kode_voucher . ')' : '' }}
                                            </td>
                                            <td class="text-end text-success fw-semibold">
                                                - Rp {{ number_format($riwayat->diskon, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr class="border-top">
                                        <td class="fw-bold fs-5 pt-2">Total Bayar</td>
                                        <td class="text-end fw-bold fs-5 pt-2" style="color: #e83e8c;">
                                            Rp {{ number_format($riwayat->total_harga ?? 0, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        {{-- Footer Nota --}}
                        <div class="text-center text-muted small mt-5 pt-3 border-top">
                            Terima kasih telah mempercayakan cucian Anda kepada <strong>Éclat Laundry</strong>.
                            <br>Invoice ini merupakan bukti transaksi yang sah.
                        </div>
                    </div>

                    {{-- Footer Modal Tombol Aksi (Tidak ikut tercetak) --}}
                    <div class="modal-footer border-0 bg-light px-4 py-3 no-print">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <button type="button" class="btn text-white rounded-pill px-4 fw-semibold"
                                style="background-color: #e83e8c;"
                                onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Style Khusus Agar Saat Cetak Hanya Notanya Saja yang Muncul --}}
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .modal.show,
            .modal.show .print-area,
            .modal.show .print-area * {
                visibility: visible;
            }
            .modal.show {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }
            .modal.show .modal-dialog {
                max-width: 100% !important;
                margin: 0 !important;
            }
            .modal.show .modal-content {
                border: none !important;
                box-shadow: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
@endsection
@extends('layouts.pelanggan')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Riwayat Transaksi Selesai</h3>
        <p class="text-muted mb-0">Arsip pesanan laundry Anda yang telah selesai.</p>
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
                                        {{ $detail->layanan->nama_layanan ?? 'Layanan' }} ({{ $detail->berat ?? $detail->jumlah }} {{ $detail->layanan->satuan ?? 'kg' }})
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Belum ada riwayat cucian yang selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
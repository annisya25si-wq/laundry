@extends('layouts.admin')

@section('title', 'Kelola Pembayaran')
@section('page-title', 'Kelola Pembayaran')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="fw-bold mb-1">Data Pembayaran Pelanggan</h5>
        <p class="text-muted small mb-0">Verifikasi bukti transfer dan konfirmasi status pembayaran pesanan laundry.</p>
    </div>

    <div class="card-body px-4 pb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th>Tanggal</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $item)
                        <tr>
                            <td class="fw-bold">
                                #{{ $item->pesanan->kode_pesanan ?? $item->pesanan_id }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->user->name ?? 'Pelanggan' }}</div>
                                <small class="text-muted">{{ $item->user->email ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border text-uppercase px-2 py-1">
                                    {{ $item->metode_pembayaran ?? '-' }}
                                </span>
                            </td>
                            <td class="fw-bold text-admin-pink">
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="small text-muted">
                                {{ $item->tanggal_pembayaran ? \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d M Y H:i') : '-' }}
                            </td>
                            <td>
                                @if($item->bukti_pembayaran)
                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-3"
                                            data-bs-toggle="modal" data-bs-target="#modalBukti{{ $item->id }}">
                                        <i class="bi bi-image me-1"></i> Lihat
                                    </button>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status_pembayaran === 'lunas')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">Lunas</span>
                                @elseif($item->status_pembayaran === 'ditolak')
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">Ditolak</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 rounded-pill">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.pembayaran.updateStatus', $item->id) }}" method="POST" class="d-inline-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    @if($item->status_pembayaran !== 'lunas')
                                        <button type="submit" name="status_pembayaran" value="lunas"
                                                class="btn btn-sm btn-success rounded-3" title="Konfirmasi Lunas"
                                                onclick="return confirm('Konfirmasi pembayaran ini sebagai LUNAS?')">
                                            <i class="bi bi-check-lg"></i> Lunas
                                        </button>
                                    @endif
                                    @if($item->status_pembayaran !== 'ditolak')
                                        <button type="submit" name="status_pembayaran" value="ditolak"
                                                class="btn btn-sm btn-outline-danger rounded-3" title="Tolak Pembayaran"
                                                onclick="return confirm('Tolak pembayaran ini?')">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>

                        @if($item->bukti_pembayaran)
                            <!-- Modal Bukti Pembayaran -->
                            <div class="modal fade" id="modalBukti{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow rounded-4">
                                        <div class="modal-header border-0 pt-4 px-4">
                                            <h5 class="modal-title fw-bold">Bukti Pembayaran #{{ $item->pesanan->kode_pesanan ?? $item->pesanan_id }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body px-4 text-center">
                                            <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}" alt="Bukti Pembayaran"
                                                 class="img-fluid rounded-3 border" style="max-height: 420px;">
                                        </div>
                                        <div class="modal-footer border-0 pb-4 px-4">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">Belum ada data pembayaran masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
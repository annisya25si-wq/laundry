<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Pesanan::with(['user', 'voucher', 'detailPesanan.layanan'])
            ->latest('tanggal_pesan');

        if ($status && in_array($status, ['menunggu', 'diterima', 'diproses', 'selesai', 'diambil'])) {
            $query->where('status_pesanan', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $pesanans = $query->paginate(10)->withQueryString();

        $counts = [
            'semua'    => Pesanan::count(),
            'menunggu' => Pesanan::where('status_pesanan', 'menunggu')->count(),
            'diterima' => Pesanan::where('status_pesanan', 'diterima')->count(),
            'diproses' => Pesanan::where('status_pesanan', 'diproses')->count(),
            'selesai'  => Pesanan::where('status_pesanan', 'selesai')->count(),
            'diambil'  => Pesanan::where('status_pesanan', 'diambil')->count(),
        ];

        return view('admin.pesanan.index', compact('pesanans', 'counts', 'status', 'search'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:menunggu,diterima,diproses,selesai,diambil',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
        ]);

        $labelStatus = $request->status_pesanan === 'diterima'
            ? 'Pesanan Diterima'
            : ucfirst($request->status_pesanan);

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} berhasil diperbarui menjadi {$labelStatus}.");
    }

    public function updateBerat(Request $request, $id)
    {
        $request->validate([
            'berat'   => 'required|array',
            'berat.*' => 'required|numeric|min:0.1',
        ]);

        $pesanan = Pesanan::with(['detailPesanan.layanan', 'voucher', 'pembayaran'])->findOrFail($id);

        $totalSubtotal = 0;
        $totalBerat    = 0;

        // 1. Hitung ulang berat & subtotal per item layanan
        foreach ($request->berat as $detailId => $beratBaru) {
            $detail = DetailPesanan::where('pesanan_id', $pesanan->id)->find($detailId);
            if ($detail && $detail->layanan) {
                $hargaSatuan  = $detail->layanan->harga ?? $detail->layanan->harga_per_kg ?? 0;
                $subtotalItem = $beratBaru * $hargaSatuan;

                $detail->update([
                    'berat'    => $beratBaru,
                    'subtotal' => $subtotalItem,
                ]);

                $totalSubtotal += $subtotalItem;
                $totalBerat    += $beratBaru;
            }
        }

        // 2. Cek ulang kriteria voucher berdasarkan total berat & subtotal baru
        $diskonBaru  = 0;
        $pesanStatus = "Berat timbangan pesanan {$pesanan->kode_pesanan} berhasil diperbarui ({$totalBerat} kg).";

        if ($pesanan->voucher) {
            $voucher = $pesanan->voucher;
            $alasanGagal = [];

            // Cek 1: Minimal Berat (kg)
            if ($voucher->min_berat > 0 && $totalBerat < $voucher->min_berat) {
                $alasanGagal[] = "berat ({$totalBerat} kg) kurang dari minimal {$voucher->min_berat} kg";
            }

            // Cek 2: Minimal Total Transaksi (Rp)
            if ($voucher->min_transaksi && $totalSubtotal < $voucher->min_transaksi) {
                $minRp = number_format($voucher->min_transaksi, 0, ',', '.');
                $alasanGagal[] = "subtotal kurang dari minimal transaksi Rp {$minRp}";
            }

            // Cek 3: Khusus Pelanggan Baru (hitung pesanan selain pesanan ini)
            if ($voucher->khusus_pelanggan_baru) {
                $pernahPesan = Pesanan::where('user_id', $pesanan->user_id)
                    ->where('id', '!=', $pesanan->id)
                    ->exists();
                if ($pernahPesan) {
                    $alasanGagal[] = "voucher khusus pelanggan baru";
                }
            }

            // Cek 4: Minimal Transaksi Selesai (Loyalitas)
            if ($voucher->min_transaksi_selesai) {
                $jumlahSelesai = Pesanan::where('user_id', $pesanan->user_id)
                    ->where('id', '!=', $pesanan->id)
                    ->whereIn('status_pesanan', ['selesai', 'diambil'])
                    ->count();
                if ($jumlahSelesai < $voucher->min_transaksi_selesai) {
                    $alasanGagal[] = "transaksi selesai baru {$jumlahSelesai}/{$voucher->min_transaksi_selesai}";
                }
            }

            if (empty($alasanGagal)) {
                // Semua syarat terpenuhi -> hitung diskon
                if ($voucher->tipe_diskon === 'persen') {
                    $diskonBaru = ($totalSubtotal * $voucher->nilai_diskon) / 100;
                    // Batasi maksimal diskon Rp 20.000
                    $diskonBaru = min($diskonBaru, 20000);
                } else {
                    $diskonBaru = min($voucher->nilai_diskon, $totalSubtotal);
                }
                $pesanStatus .= " Voucher {$voucher->kode_voucher} aktif.";
            } else {
                // Ada syarat yang belum terpenuhi -> diskon dinolkan sementara
                $diskonBaru = 0;
                $pesanStatus .= " Voucher {$voucher->kode_voucher} tidak berlaku sementara karena " . implode(', ', $alasanGagal) . ".";
            }
        }

        $totalAkhir = max(0, $totalSubtotal - $diskonBaru);

        // 3. Simpan perubahan ke tabel pesanan
        $pesanan->update([
            'diskon'      => $diskonBaru,
            'total_harga' => $totalAkhir,
        ]);

        // 4. Sinkronkan jumlah tagihan di tabel pembayaran jika datanya ada
        if ($pesanan->pembayaran) {
            $pesanan->pembayaran->update([
                'jumlah_bayar' => $totalAkhir,
            ]);
        }

        return back()->with('success', $pesanStatus);
    }

    public function destroy($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
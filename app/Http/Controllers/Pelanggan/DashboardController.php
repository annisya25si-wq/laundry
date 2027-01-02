<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $pesanans = Pesanan::where('user_id', $userId)
            ->latest()
            ->get();
        $pesananMenunggu = $pesanans->where('status_pesanan', 'menunggu')->count();
        $pesananDiproses = $pesanans->whereIn('status_pesanan', ['diterima', 'diproses', 'dicuci', 'disetrika'])->count();
        $pesananSelesai = $pesanans->where('status_pesanan', 'selesai')->count();

        return view('pelanggan.dashboard', compact(
            'pesanans',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananSelesai'
        ));
    }

    public function createPesanan()
    {
        $layanans = Layanan::where('status', 'aktif')->get();
        $vouchers = Voucher::where('status', 'aktif')->get();

        return view('pelanggan.pesanan-create', compact('layanans', 'vouchers'));
    }

    public function storePesanan(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,id',
            'jumlah' => 'required|numeric|min:1',
            'kode_voucher' => 'nullable|string',
            'catatan' => 'nullable|string|max:255',
        ], [
            'layanan_id.required' => 'Silakan pilih jenis layanan terlebih dahulu.',
            'jumlah.required' => 'Masukkan perkiraan berat (kg) atau jumlah item.',
            'jumlah.min' => 'Minimal pemesanan adalah 1 kg/item.',
        ]);

        $layanan = Layanan::findOrFail($request->layanan_id);
        $subtotal = $layanan->harga * $request->jumlah;
        $diskon = 0;
        $voucherId = null;

        if ($request->filled('kode_voucher')) {
            $voucher = Voucher::with('layanan')
                ->where('kode_voucher', strtoupper(trim($request->kode_voucher)))
                ->where('status', 'aktif')
                ->first();

            if (!$voucher) {
                return back()->withInput()->withErrors(['kode_voucher' => 'Kode voucher tidak ditemukan atau sudah tidak aktif.']);
            }

            // Cek khusus layanan tertentu
            if ($voucher->layanan_id && $request->layanan_id != $voucher->layanan_id) {
                return back()->withInput()->withErrors([
                    'kode_voucher' => 'Voucher ini hanya berlaku untuk layanan ' . ($voucher->layanan->nama_layanan ?? 'tertentu') . '.',
                ]);
            }

            // Cek hari berlaku (Happy Hour)
            if ($voucher->hari_berlaku) {
                $hariIni = strtolower(now()->locale('id')->dayName);
                $daftarHari = array_map('trim', explode(',', strtolower($voucher->hari_berlaku)));

                if (!in_array($hariIni, $daftarHari)) {
                    return back()->withInput()->withErrors([
                        'kode_voucher' => 'Voucher ini hanya berlaku di hari: ' . ucwords(str_replace(',', ', ', $voucher->hari_berlaku)) . '.',
                    ]);
                }
            }

            // 1. Cek Khusus Pelanggan Baru (ECLATBARU)
            if ($voucher->khusus_pelanggan_baru) {
                $pernahPesan = Pesanan::where('user_id', Auth::id())->exists();
                if ($pernahPesan) {
                    return back()->withInput()->withErrors([
                        'kode_voucher' => "Voucher {$voucher->kode_voucher} khusus untuk pelanggan baru (transaksi pertama).",
                    ]);
                }
            }

            // 2. Cek Minimal Berat (hanya jika min_berat > 0)
            $minimalBerat = $voucher->min_berat ?? $voucher->minimal_berat ?? 0;
            if ($minimalBerat > 0 && $request->jumlah < $minimalBerat) {
                return back()->withInput()->withErrors([
                    'kode_voucher' => "Voucher {$voucher->kode_voucher} hanya berlaku untuk pemesanan minimal {$minimalBerat} kg/item."
                ]);
            }

            // 3. Cek Minimal Transaksi dalam Rupiah (KILAT10RB / HEMAT5K)
            $minimalTransaksi = $voucher->min_transaksi ?? $voucher->minimal_transaksi ?? 0;
            if ($minimalTransaksi > 0 && $subtotal < $minimalTransaksi) {
                $kurang = number_format($minimalTransaksi - $subtotal, 0, ',', '.');
                return back()->withInput()->withErrors([
                    'kode_voucher' => 'Minimal transaksi untuk voucher ini adalah Rp ' . number_format($minimalTransaksi, 0, ',', '.') . ". Tambah Rp {$kurang} lagi."
                ]);
            }

            // 4. Cek Loyalitas / Jumlah Transaksi Selesai (PELANGGANSETIA)
            if ($voucher->min_transaksi_selesai) {
                $jumlahSelesai = Pesanan::where('user_id', Auth::id())
                    ->whereIn('status_pesanan', ['selesai', 'diambil'])
                    ->count();

                if ($jumlahSelesai < $voucher->min_transaksi_selesai) {
                    return back()->withInput()->withErrors([
                        'kode_voucher' => "Voucher khusus pelanggan setia (min. {$voucher->min_transaksi_selesai} transaksi selesai). Progres Anda saat ini: {$jumlahSelesai}/{$voucher->min_transaksi_selesai}."
                    ]);
                }
            }

            $voucherId = $voucher->id;
            if (($voucher->tipe_diskon ?? 'nominal') === 'persen') {
                $diskon = ($subtotal * $voucher->nilai_diskon) / 100;
                // Batasi maksimal diskon Rp 20.000
                $diskon = min($diskon, 20000);
            } else {
                $diskon = min($voucher->nilai_diskon, $subtotal);
            }
        }

        $totalHarga = max(0, $subtotal - $diskon);
        $kodePesanan = 'ECL-' . date('ymd') . '-' . strtoupper(Str::random(4));

        DB::transaction(function () use ($request, $layanan, $subtotal, $diskon, $totalHarga, $voucherId, $kodePesanan) {
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'voucher_id' => $voucherId,
                'kode_pesanan' => $kodePesanan,
                'tanggal_pesan' => now(),
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'status_pesanan' => 'menunggu',
                'catatan' => $request->catatan,
            ]);

            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'layanan_id' => $layanan->id,
                'berat' => $request->berat ?? $request->jumlah ?? $request->berat_cucian ?? ($subtotal / max(1, $layanan->harga)),
                'jumlah' => $request->jumlah,
                'harga_satuan' => $layanan->harga,
                'subtotal' => $subtotal,
            ]);
        });

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Pesanan berhasil dibuat! Tunjukkan kode ' . $kodePesanan . ' saat drop-off cucian di outlet.');
    }

    public function statusLaundry()
    {
        $pesanans = Pesanan::with(['detailPesanan.layanan', 'voucher'])
            ->where('user_id', Auth::id())
            ->whereIn('status_pesanan', ['menunggu', 'diterima', 'diproses', 'dicuci', 'disetrika', 'selesai'])
            ->latest()
            ->get();

        return view('pelanggan.status', compact('pesanans'));
    }

    public function pembayaran()
    {
        $pesanans = Pesanan::with(['detailPesanan.layanan', 'voucher', 'pembayaran'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalBelumBayar = $pesanans->filter(function ($p) {
            $status = $p->pembayaran->status_pembayaran ?? 'belum_bayar';
            return $status === 'belum_bayar';
        })->sum('total_harga');

        $menungguVerifikasi = $pesanans->filter(function ($p) {
            return ($p->pembayaran->status_pembayaran ?? '') === 'menunggu_verifikasi';
        })->count();

        $totalLunas = $pesanans->filter(function ($p) {
            return ($p->pembayaran->status_pembayaran ?? '') === 'lunas';
        })->sum('total_harga');

        return view('pelanggan.pembayaran', compact(
            'pesanans',
            'totalBelumBayar',
            'menungguVerifikasi',
            'totalLunas'
        ));
    }

    public function prosesPembayaran(Request $request, $id)
    {
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'metode_pembayaran' => 'required|in:cash,transfer',
            'bukti_pembayaran' => 'required_if:metode_pembayaran,transfer|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'bukti_pembayaran.required_if' => 'Harap unggah foto bukti transfer.',
            'bukti_pembayaran.image' => 'File harus berupa gambar (JPG/PNG).',
            'bukti_pembayaran.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->metode_pembayaran === 'transfer') {
            $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            Pembayaran::updateOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'user_id' => Auth::id(),
                    'jumlah' => $pesanan->total_harga,
                    'metode_pembayaran' => 'transfer',
                    'status_pembayaran' => 'menunggu_verifikasi',
                    'tanggal_pembayaran' => now(),
                    'bukti_pembayaran' => $path,
                ]
            );

            return back()->with('success', 'Bukti transfer berhasil dikirim! Admin akan segera memverifikasi pembayaran Anda.');
        }

        Pembayaran::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            [
                'user_id' => Auth::id(),
                'jumlah' => $pesanan->total_harga,
                'metode_pembayaran' => 'cash',
                'status_pembayaran' => 'belum_bayar',
                'tanggal_pembayaran' => now(),
                'bukti_pembayaran' => null,
            ]
        );

        return back()->with('success', 'Metode pembayaran Cash dipilih. Silakan bayar tunai saat di outlet.');
    }

    public function voucher()
    {
        $vouchers = Voucher::with('layanan')
            ->orderByRaw("
                CASE
                    WHEN status = 'aktif' AND tanggal_berakhir >= CURDATE() THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('tanggal_berakhir', 'asc')
            ->get();

        $pesananTerakhir = Pesanan::with('detailPesanan')
            ->where('user_id', Auth::id())
            ->whereIn('status_pesanan', ['menunggu', 'diterima', 'diproses', 'dicuci', 'disetrika'])
            ->latest()
            ->first();

        $beratCucianSaatIni = $pesananTerakhir
            ? $pesananTerakhir->detailPesanan->sum('jumlah')
            : null;

        // Data tambahan untuk indikator di halaman Voucher Saya
        $jumlahSelesai = Pesanan::where('user_id', Auth::id())
            ->whereIn('status_pesanan', ['selesai', 'diambil'])
            ->count();

        $isPelangganBaru = !Pesanan::where('user_id', Auth::id())->exists();

        return view('pelanggan.voucher', compact('vouchers', 'beratCucianSaatIni', 'jumlahSelesai', 'isPelangganBaru'));
    }

    public function klaimVoucher(Request $request)
    {
        $request->validate([
            'kode_voucher' => 'required|string|max:50',
        ], [
            'kode_voucher.required' => 'Masukkan kode voucher terlebih dahulu.',
        ]);

        $kode = strtoupper(trim($request->kode_voucher));
        $voucher = Voucher::where('kode_voucher', $kode)->first();

        if (!$voucher) {
            return back()->withErrors(['kode_voucher' => "Kode voucher '{$kode}' tidak ditemukan."]);
        }

        $isExpired = $voucher->status !== 'aktif'
            || (!empty($voucher->tanggal_berakhir) && \Carbon\Carbon::parse($voucher->tanggal_berakhir)->endOfDay()->lt(now()))
            || (isset($voucher->kuota) && $voucher->kuota <= 0);

        if ($isExpired) {
            return back()->withErrors(['kode_voucher' => "Voucher '{$kode}' sudah kedaluwarsa atau kuotanya telah habis."]);
        }

        $claimed = session('claimed_vouchers', []);
        if (!in_array($kode, $claimed)) {
            $claimed[] = $kode;
            session(['claimed_vouchers' => $claimed]);
        }

        return back()->with('success', "Voucher {$kode} berhasil diklaim dan siap digunakan!");
    }

    public function riwayat()
    {
        $riwayats = Pesanan::with(['detailPesanan.layanan', 'voucher', 'pembayaran'])
            ->where('user_id', Auth::id())
            ->whereIn('status_pesanan', ['selesai', 'diambil'])
            ->latest('updated_at')
            ->get();

        return view('pelanggan.riwayat', compact('riwayats'));
    }

    public function profil()
    {
        $user = Auth::user();
        return view('pelanggan.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan pengguna lain.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar pada akun lain.',
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Data profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Masukkan password lama terlebih dahulu.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Masukkan password baru.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password akun berhasil diubah!');
    }
}
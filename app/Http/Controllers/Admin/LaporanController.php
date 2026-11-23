<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->filled('tanggal_mulai')
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : Carbon::now()->startOfMonth()->startOfDay();

        $tanggalAkhir = $request->filled('tanggal_akhir')
            ? Carbon::parse($request->tanggal_akhir)->endOfDay()
            : Carbon::now()->endOfDay();

        $pesanans = Pesanan::with(['user', 'pembayaran', 'detailPesanan.layanan'])
            ->whereBetween('created_at', [$tanggalMulai, $tanggalAkhir])
            ->latest()
            ->get();

        // Hitung total pendapatan dari pesanan yang pembayarannya berstatus 'lunas'
        $totalPendapatan = $pesanans->filter(function ($item) {
            return optional($item->pembayaran)->status_pembayaran === 'lunas';
        })->sum('total_harga');

        $totalPesanan = $pesanans->count();
        $totalDiskon  = $pesanans->sum('diskon');
        $pesananSelesai = $pesanans->where('status_pesanan', 'selesai')->count();

        return view('admin.laporan.index', [
            'pesanans'        => $pesanans,
            'tanggalMulai'    => $tanggalMulai->format('Y-m-d'),
            'tanggalAkhir'    => $tanggalAkhir->format('Y-m-d'),
            'totalPendapatan' => $totalPendapatan,
            'totalPesanan'    => $totalPesanan,
            'totalDiskon'     => $totalDiskon,
            'pesananSelesai'  => $pesananSelesai,
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Voucher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua layanan yang aktif
        $layanans = Layanan::where('status', 'aktif')->get();

        // Ambil 3 voucher khusus untuk ditampilkan di landing page
        $vouchers = Voucher::where('status', 'aktif')
            ->whereIn('kode_voucher', ['LAUNDRYHEBAT', 'HEMAT5K', 'ECLATBARU'])
            ->get();

        return view('welcome', compact('layanans', 'vouchers'));
    }
}
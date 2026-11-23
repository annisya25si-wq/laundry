<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with(['pesanan', 'user'])
            ->latest()
            ->get();

        return view('admin.pembayaran.index', compact('pembayarans'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        $request->validate([
            'status_pembayaran' => 'required|in:menunggu,lunas,ditolak',
        ]);

        $pembayaran->update([
            'status_pembayaran'  => $request->status_pembayaran,
            'tanggal_pembayaran' => $request->status_pembayaran === 'lunas'
                ? ($pembayaran->tanggal_pembayaran ?? now())
                : $pembayaran->tanggal_pembayaran,
        ]);

        return redirect()->route('admin.pembayaran.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
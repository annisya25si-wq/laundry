<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::latest()->get();
        return view('admin.voucher.index', compact('vouchers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_voucher'     => 'required|string|max:50|unique:voucher,kode_voucher',
            'tipe_diskon'      => 'required|in:persen,nominal',
            'nilai_diskon'     => 'required|numeric|min:1',
            'min_berat'        => 'required|numeric|min:0',
            'tanggal_berakhir' => 'required|date',
            'kuota'            => 'required|integer|min:1',
            'status'           => 'required|in:aktif,nonaktif',
        ]);

        Voucher::create([
            'kode_voucher'     => strtoupper(trim($request->kode_voucher)),
            'tipe_diskon'      => $request->tipe_diskon,
            'nilai_diskon'     => $request->nilai_diskon,
            'min_berat'        => $request->min_berat,
            'tanggal_berakhir' => $request->tanggal_berakhir,
            'kuota'            => $request->kuota,
            'kuota_terpakai'   => 0,
            'status'           => $request->status,
        ]);

        return redirect()->route('admin.voucher.index')
            ->with('success', 'Voucher baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $voucher = Voucher::findOrFail($id);

        $request->validate([
            'kode_voucher'     => 'required|string|max:50|unique:voucher,kode_voucher,' . $voucher->id,
            'tipe_diskon'      => 'required|in:persen,nominal',
            'nilai_diskon'     => 'required|numeric|min:1',
            'min_berat'        => 'required|numeric|min:0',
            'tanggal_berakhir' => 'required|date',
            'kuota'            => 'required|integer|min:1',
            'status'           => 'required|in:aktif,nonaktif',
        ]);

        $voucher->update([
            'kode_voucher'     => strtoupper(trim($request->kode_voucher)),
            'tipe_diskon'      => $request->tipe_diskon,
            'nilai_diskon'     => $request->nilai_diskon,
            'min_berat'        => $request->min_berat,
            'tanggal_berakhir' => $request->tanggal_berakhir,
            'kuota'            => $request->kuota,
            'status'           => $request->status,
        ]);

        return redirect()->route('admin.voucher.index')
            ->with('success', 'Data voucher berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->delete();

        return redirect()->route('admin.voucher.index')
            ->with('success', 'Voucher berhasil dihapus.');
    }
}
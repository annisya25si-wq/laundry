<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::with('layanan')
            ->orderByRaw("
                CASE
                    WHEN status = 'aktif' AND tanggal_berakhir >= CURDATE() AND (kuota - kuota_terpakai) > 0 THEN 0
                    ELSE 1
                END
            ")
            ->orderBy('tanggal_berakhir', 'asc')
            ->latest()
            ->get();
        $layanans = Layanan::all();

        return view('admin.voucher.index', compact('vouchers', 'layanans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_voucher'          => 'required|string|max:50|unique:voucher,kode_voucher',
            'tipe_diskon'           => 'required|in:persen,nominal',
            'nilai_diskon'          => 'required|numeric|min:1',
            'min_berat'             => 'nullable|numeric|min:0',
            'min_transaksi'         => 'nullable|numeric|min:0',
            'khusus_pelanggan_baru' => 'nullable|boolean',
            'min_transaksi_selesai' => 'nullable|integer|min:0',
            'tanggal_berakhir'      => 'required|date',
            'kuota'                 => 'required|integer|min:1',
            'status'                => 'required|in:aktif,nonaktif',
            'layanan_id'            => 'nullable|exists:layanan,id',
            'hari_berlaku'          => 'nullable|string|max:100',
        ]);

        if ($request->tipe_diskon === 'persen' && $request->nilai_diskon > 30) {
            return back()->withInput()->withErrors([
                'nilai_diskon' => 'Diskon persentase maksimal 30%.',
            ]);
        }

        Voucher::create([
            'kode_voucher'          => strtoupper(trim($request->kode_voucher)),
            'tipe_diskon'           => $request->tipe_diskon,
            'nilai_diskon'          => $request->nilai_diskon,
            'min_berat'             => $request->min_berat ?? 0,
            'min_transaksi'         => $request->min_transaksi ?: null,
            'khusus_pelanggan_baru' => $request->boolean('khusus_pelanggan_baru'),
            'min_transaksi_selesai' => $request->min_transaksi_selesai ?: null,
            'tanggal_berakhir'      => $request->tanggal_berakhir,
            'kuota'                 => $request->kuota,
            'kuota_terpakai'        => 0,
            'status'                => $request->status,
            'layanan_id'            => $request->layanan_id,
            'hari_berlaku'          => $request->hari_berlaku ? strtolower(trim($request->hari_berlaku)) : null,
        ]);

        return redirect()->route('admin.voucher.index')
            ->with('success', 'Voucher baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $voucher = Voucher::findOrFail($id);

        $request->validate([
            'kode_voucher'          => 'required|string|max:50|unique:voucher,kode_voucher,' . $voucher->id,
            'tipe_diskon'           => 'required|in:persen,nominal',
            'nilai_diskon'          => 'required|numeric|min:1',
            'min_berat'             => 'nullable|numeric|min:0',
            'min_transaksi'         => 'nullable|numeric|min:0',
            'khusus_pelanggan_baru' => 'nullable|boolean',
            'min_transaksi_selesai' => 'nullable|integer|min:0',
            'tanggal_berakhir'      => 'required|date',
            'kuota'                 => 'required|integer|min:1',
            'status'                => 'required|in:aktif,nonaktif',
            'layanan_id'            => 'nullable|exists:layanan,id',
            'hari_berlaku'          => 'nullable|string|max:100',
        ]);

        if ($request->tipe_diskon === 'persen' && $request->nilai_diskon > 30) {
            return back()->withInput()->withErrors([
                'nilai_diskon' => 'Diskon persentase maksimal 30%.',
            ]);
        }

        $voucher->update([
            'kode_voucher'          => strtoupper(trim($request->kode_voucher)),
            'tipe_diskon'           => $request->tipe_diskon,
            'nilai_diskon'          => $request->nilai_diskon,
            'min_berat'             => $request->min_berat ?? 0,
            'min_transaksi'         => $request->min_transaksi ?: null,
            'khusus_pelanggan_baru' => $request->boolean('khusus_pelanggan_baru'),
            'min_transaksi_selesai' => $request->min_transaksi_selesai ?: null,
            'tanggal_berakhir'      => $request->tanggal_berakhir,
            'kuota'                 => $request->kuota,
            'status'                => $request->status,
            'layanan_id'            => $request->layanan_id,
            'hari_berlaku'          => $request->hari_berlaku ? strtolower(trim($request->hari_berlaku)) : null,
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
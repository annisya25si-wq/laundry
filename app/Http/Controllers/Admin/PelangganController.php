<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = User::where('role', 'pelanggan')
            ->latest()
            ->get();

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function toggleStatus($id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $pelanggan->update([
            'status' => $pelanggan->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Status akun pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Akun pelanggan berhasil dihapus.');
    }
}
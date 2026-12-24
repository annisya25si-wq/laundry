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

    public function update(Request $request, $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $pelanggan->id,
            'email' => 'required|email|max:255|unique:users,email,' . $pelanggan->id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $pelanggan->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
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
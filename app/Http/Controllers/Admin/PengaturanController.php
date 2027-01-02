<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $settings = Pengaturan::pluck('value', 'key')->toArray();

        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            // 1. Hero Section
            'hero_badge',
            'hero_title',
            'hero_title_highlight',
            'hero_subtitle',
            'hero_card_title',
            'hero_card_subtitle',
            'hero_card_badge',

            // 2. Cara Pesan (Heading + 4 Langkah Mudah Mencuci)
            'cara_pesan_badge',
            'cara_pesan_title',
            'cara_pesan_subtitle',
            'step_1_title',
            'step_1_desc',
            'step_2_title',
            'step_2_desc',
            'step_3_title',
            'step_3_desc',
            'step_4_title',
            'step_4_desc',

            // 3. Katalog Layanan, Fasilitas & Voucher (Heading)
            'layanan_title',
            'layanan_subtitle',
            'fasilitas_title',
            'fasilitas_subtitle',
            'voucher_title',
            'voucher_subtitle',

            // 4. Footer, Lokasi Drop-off & Kontak Outlet
            'nama_outlet',
            'footer_desc',
            'jam_buka',
            'lokasi_title',
            'alamat',
            'whatsapp',
            'email_kontak',
            'footer_copyright',
            'footer_tagline',
        ];

        $request->validate([
            'hero_title' => 'required|string|max:150',
            'hero_subtitle' => 'required|string|max:500',
            'nama_outlet' => 'required|string|max:100',
            'whatsapp' => 'required|string|max:30',
            'email_kontak' => 'nullable|email|max:100',
            'alamat' => 'required|string|max:300',
            'jam_buka' => 'required|string|max:100',
        ]);

        foreach ($keys as $key) {
            Pengaturan::setValue($key, $request->input($key));
        }

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan landing page berhasil diperbarui.');
    }
}
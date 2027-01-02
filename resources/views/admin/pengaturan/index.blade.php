@extends('layouts.admin')
@section('title', 'Pengaturan Landing Page')
@section('page-title', 'Pengaturan')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Pengaturan Landing Page</h5>
                <p class="text-muted small mb-0">Edit teks beranda, judul setiap bagian, isi 4 langkah mencuci, serta informasi kontak & lokasi outlet yang tampil di halaman depan.</p>
            </div>
            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary rounded-3 btn-sm mt-2 mt-md-0">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Landing Page
            </a>
        </div>

        <form action="{{ route('admin.pengaturan.update') }}" method="POST">
            @csrf
            @method('PUT')

            <!-- 1. Bagian Utama (Hero) -->
            <h6 class="fw-bold text-admin-pink mb-3">
                <i class="bi bi-layout-text-window-reverse me-1"></i> 1. Bagian Beranda (Hero)
            </h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Badge Atas Hero</label>
                    <input type="text" name="hero_badge" class="form-control rounded-3"
                           value="{{ old('hero_badge', $settings['hero_badge'] ?? 'Online Booking • Drop-off & Pick-up Outlet') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Outlet</label>
                    <input type="text" name="nama_outlet" class="form-control rounded-3"
                           value="{{ old('nama_outlet', $settings['nama_outlet'] ?? 'Éclat Laundry') }}" required>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold small">Judul Utama (Hitam)</label>
                    <input type="text" name="hero_title" class="form-control rounded-3"
                           value="{{ old('hero_title', $settings['hero_title'] ?? 'Pakaian Bersih, Wangi & Rapi') }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Teks Aksen Pink</label>
                    <input type="text" name="hero_title_highlight" class="form-control rounded-3"
                           value="{{ old('hero_title_highlight', $settings['hero_title_highlight'] ?? 'Tanpa Antre.') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Deskripsi Hero</label>
                    <textarea name="hero_subtitle" rows="3" class="form-control rounded-3" required>{{ old('hero_subtitle', $settings['hero_subtitle'] ?? 'Pesan layanan laundry dari rumah, tunjukkan Kode Pesanan saat menyerahkan cucian ke outlet kami, dan pantau status cucian Anda secara real-time sebelum datang mengambilnya.') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Judul Kartu Highlight</label>
                    <input type="text" name="hero_card_title" class="form-control rounded-3"
                           value="{{ old('hero_card_title', $settings['hero_card_title'] ?? '1 Mesin 1 Pelanggan') }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Subjudul Kartu Highlight</label>
                    <input type="text" name="hero_card_subtitle" class="form-control rounded-3"
                           value="{{ old('hero_card_subtitle', $settings['hero_card_subtitle'] ?? 'Higienis, pakaian tidak tercampur & pewangi tahan lama') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Badge Kartu Highlight</label>
                    <input type="text" name="hero_card_badge" class="form-control rounded-3"
                           value="{{ old('hero_card_badge', $settings['hero_card_badge'] ?? '100% Higienis') }}">
                </div>
            </div>

            <hr class="my-4">

            <!-- 2. Judul Section -->
            <h6 class="fw-bold text-admin-pink mb-3">
                <i class="bi bi-card-heading me-1"></i> 2. Judul Bagian (Cara Pesan, Layanan, Fasilitas & Voucher)
            </h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Label Atas Cara Pesan</label>
                    <input type="text" name="cara_pesan_badge" class="form-control rounded-3"
                           value="{{ old('cara_pesan_badge', $settings['cara_pesan_badge'] ?? 'ALUR PRAKTIS DI OUTLET') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Judul Cara Pesan</label>
                    <input type="text" name="cara_pesan_title" class="form-control rounded-3"
                           value="{{ old('cara_pesan_title', $settings['cara_pesan_title'] ?? '4 Langkah Mudah Mencuci') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Subjudul Cara Pesan</label>
                    <input type="text" name="cara_pesan_subtitle" class="form-control rounded-3"
                           value="{{ old('cara_pesan_subtitle', $settings['cara_pesan_subtitle'] ?? 'Cukup booking dari rumah, antar ke outlet, dan ambil saat sudah selesai') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Judul Katalog Layanan</label>
                    <input type="text" name="layanan_title" class="form-control rounded-3"
                           value="{{ old('layanan_title', $settings['layanan_title'] ?? 'Pilihan Perawatan Pakaian Terbaik') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Subjudul Katalog Layanan</label>
                    <input type="text" name="layanan_subtitle" class="form-control rounded-3"
                           value="{{ old('layanan_subtitle', $settings['layanan_subtitle'] ?? 'Harga transparan per kilogram maupun per satuan item') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Judul Fasilitas</label>
                    <input type="text" name="fasilitas_title" class="form-control rounded-3"
                           value="{{ old('fasilitas_title', $settings['fasilitas_title'] ?? 'Bersih, Terawat & Profesional') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Subjudul Fasilitas</label>
                    <input type="text" name="fasilitas_subtitle" class="form-control rounded-3"
                           value="{{ old('fasilitas_subtitle', $settings['fasilitas_subtitle'] ?? 'Setiap pakaian ditangani dengan mesin modern dan proses penyetrikaan uap higienis') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Judul Bagian Voucher</label>
                    <input type="text" name="voucher_title" class="form-control rounded-3"
                           value="{{ old('voucher_title', $settings['voucher_title'] ?? 'Voucher Diskon Pelanggan') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Subjudul Bagian Voucher</label>
                    <input type="text" name="voucher_subtitle" class="form-control rounded-3"
                           value="{{ old('voucher_subtitle', $settings['voucher_subtitle'] ?? 'Gunakan kode voucher saat membuat pesanan online untuk potongan harga langsung') }}">
                </div>
            </div>

            <hr class="my-4">

            <!-- 3. Isi 4 Langkah Mudah Mencuci (01–04) -->
            <h6 class="fw-bold text-admin-pink mb-3">
                <i class="bi bi-list-ol me-1"></i> 3. Isi 4 Langkah Mudah Mencuci (01–04)
            </h6>
            <div class="row g-3 mb-4">
                <!-- Langkah 01 -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <span class="badge bg-admin-pink mb-2">Langkah 01</span>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Judul</label>
                            <input type="text" name="step_1_title" class="form-control rounded-3"
                                   value="{{ old('step_1_title', $settings['step_1_title'] ?? 'Booking Layanan Online') }}">
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="step_1_desc" rows="2" class="form-control rounded-3">{{ old('step_1_desc', $settings['step_1_desc'] ?? 'Pilih jenis cuci, masukkan estimasi berat/item, dan klaim voucher promo.') }}</textarea>
                        </div>
                    </div>
                </div>
                <!-- Langkah 02 -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <span class="badge bg-admin-pink mb-2">Langkah 02</span>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Judul</label>
                            <input type="text" name="step_2_title" class="form-control rounded-3"
                                   value="{{ old('step_2_title', $settings['step_2_title'] ?? 'Serahkan ke Outlet') }}">
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="step_2_desc" rows="2" class="form-control rounded-3">{{ old('step_2_desc', $settings['step_2_desc'] ?? 'Datang ke outlet Éclat Laundry dan tunjukkan Kode Pesanan Anda ke petugas.') }}</textarea>
                        </div>
                    </div>
                </div>
                <!-- Langkah 03 -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <span class="badge bg-admin-pink mb-2">Langkah 03</span>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Judul</label>
                            <input type="text" name="step_3_title" class="form-control rounded-3"
                                   value="{{ old('step_3_title', $settings['step_3_title'] ?? 'Pantau Progres Real-Time') }}">
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="step_3_desc" rows="2" class="form-control rounded-3">{{ old('step_3_desc', $settings['step_3_desc'] ?? 'Cek status cucian (Menunggu, Diproses, hingga Selesai) langsung dari dashboard.') }}</textarea>
                        </div>
                    </div>
                </div>
                <!-- Langkah 04 -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border bg-light h-100">
                        <span class="badge bg-admin-pink mb-2">Langkah 04</span>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Judul</label>
                            <input type="text" name="step_4_title" class="form-control rounded-3"
                                   value="{{ old('step_4_title', $settings['step_4_title'] ?? 'Ambil Cucian Rapi') }}">
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">Deskripsi</label>
                            <textarea name="step_4_desc" rows="2" class="form-control rounded-3">{{ old('step_4_desc', $settings['step_4_desc'] ?? 'Datang ke outlet saat status sudah Selesai untuk mengambil pakaian wangi Anda.') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- 4. Footer, Lokasi Drop-off & Kontak Outlet -->
            <h6 class="fw-bold text-admin-pink mb-3">
                <i class="bi bi-shop me-1"></i> 4. Lokasi Drop-off, Kontak & Footer
            </h6>
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label fw-semibold small">Deskripsi Singkat Footer</label>
                    <textarea name="footer_desc" rows="2" class="form-control rounded-3">{{ old('footer_desc', $settings['footer_desc'] ?? 'Layanan laundry modern berbasis online booking dengan standar 1 Mesin 1 Pelanggan. Antar cucian ke outlet tanpa antre, pantau progres secara real-time, dan ambil saat sudah rapi & wangi.') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Jam Buka</label>
                    <input type="text" name="jam_buka" class="form-control rounded-3"
                           value="{{ old('jam_buka', $settings['jam_buka'] ?? 'Buka Setiap Hari: 07.00 – 21.00 WIB') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Label Lokasi Outlet</label>
                    <input type="text" name="lokasi_title" class="form-control rounded-3"
                           value="{{ old('lokasi_title', $settings['lokasi_title'] ?? 'Outlet Utama Éclat Laundry') }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small">Alamat Lengkap Outlet</label>
                    <input type="text" name="alamat" class="form-control rounded-3"
                           value="{{ old('alamat', $settings['alamat'] ?? 'Jl. Melati Indah, Kota Pekanbaru') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control rounded-3"
                           value="{{ old('whatsapp', $settings['whatsapp'] ?? '+62 812-3333-7890') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Email Kontak</label>
                    <input type="email" name="email_kontak" class="form-control rounded-3"
                           value="{{ old('email_kontak', $settings['email_kontak'] ?? 'haloeclatlaundry@gmail.com') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Teks Copyright Footer (Kiri)</label>
                    <input type="text" name="footer_copyright" class="form-control rounded-3"
                           value="{{ old('footer_copyright', $settings['footer_copyright'] ?? '© 2027 Éclat Laundry. All rights reserved.') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tagline Footer (Kanan)</label>
                    <input type="text" name="footer_tagline" class="form-control rounded-3"
                           value="{{ old('footer_tagline', $settings['footer_tagline'] ?? 'Sistem Drop-off & Pick-up Mandiri') }}">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-admin-pink px-4 py-2 rounded-3">
                    <i class="bi bi-check-lg me-1"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
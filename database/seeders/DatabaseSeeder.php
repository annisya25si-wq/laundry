<?php

namespace Database\Seeders;

use App\Models\DetailPesanan;
use App\Models\Layanan;
use App\Models\Pesanan;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Éclat Laundry
        User::firstOrCreate(
            ['email' => 'admin@eclatlaundry.com'],
            [
                'name' => 'Admin Éclat',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'aktif',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Sudirman No. 10, Pekanbaru',
            ]
        );

        // 2. Akun Pelanggan Contoh
        $pelangganData = [
            [
                'email' => 'annisya@gmail.com',
                'name' => 'Annisya Putri',
                'username' => 'annisya',
                'no_hp' => '082298765432',
                'alamat' => 'Jl. Melati Indah No. 5, Pekanbaru',
            ],
            [
                'email' => 'nadia.ramadhani@gmail.com',
                'name' => 'Nadia Ramadhani',
                'username' => 'nadia',
                'no_hp' => '081371122334',
                'alamat' => 'Jl. Soekarno Hatta No. 88, Pekanbaru',
            ],
            [
                'email' => 'dimas.pratama@gmail.com',
                'name' => 'Dimas Pratama',
                'username' => 'dimas',
                'no_hp' => '085265432198',
                'alamat' => 'Jl. Arifin Ahmad No. 21, Pekanbaru',
            ],
            [
                'email' => 'salsa.billa@gmail.com',
                'name' => 'Salsabila Khairunnisa',
                'username' => 'salsabila',
                'no_hp' => '082170098877',
                'alamat' => 'Jl. Tuanku Tambusai No. 45, Pekanbaru',
            ],
        ];

        $users = [];
        foreach ($pelangganData as $p) {
            $users[] = User::firstOrCreate(
                ['email' => $p['email']],
                [
                    'name' => $p['name'],
                    'username' => $p['username'],
                    'password' => Hash::make('password123'),
                    'role' => 'pelanggan',
                    'status' => 'aktif',
                    'no_hp' => $p['no_hp'],
                    'alamat' => $p['alamat'],
                ]
            );
        }

        // 3. Data Layanan Awal
        $layanansData = [
            [
                'nama_layanan' => 'Cuci Komplit Reguler',
                'harga' => 7000,
                'satuan' => 'kg',
                'deskripsi' => 'Cuci bersih, kering sempurna, setrika uap rapi, dan parfum premium tahan lama (2-3 hari).',
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Cuci Express Kilat 6 Jam',
                'harga' => 14000,
                'satuan' => 'kg',
                'deskripsi' => 'Layanan prioritas selesai dalam 6 jam dengan lipatan rapi dan wangi eksklusif.',
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Dry Clean Jas & Gaun',
                'harga' => 25000,
                'satuan' => 'pcs',
                'deskripsi' => 'Perawatan khusus bahan sensitif, jas, kebaya, dan gaun pesta tanpa merusak serat kain.',
                'status' => 'aktif',
            ],
            [
                'nama_layanan' => 'Cuci Bedcover & Selimut',
                'harga' => 30000,
                'satuan' => 'pcs',
                'deskripsi' => 'Pencucian mendalam anti tungau dan pengeringan higienis untuk bedcover ukuran besar.',
                'status' => 'aktif',
            ],
        ];

        $layanans = [];
        foreach ($layanansData as $item) {
            $layanans[] = Layanan::firstOrCreate(['nama_layanan' => $item['nama_layanan']], $item);
        }

        // 4. Data Voucher Awal
        $voucher = Voucher::firstOrCreate(
            ['kode_voucher' => 'ECLATBARU'],
            [
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 15,
                'min_berat' => 3,
                'tanggal_berakhir' => now()->addMonths(3),
                'kuota' => 50,
                'kuota_terpakai' => 0,
                'status' => 'aktif',
            ]
        );

        // 5. Data Pesanan Dummy (9 pesanan tambahan agar total > 10 untuk Pagination)
        $statuses = ['menunggu', 'diproses', 'selesai', 'diambil'];

        for ($i = 1; $i <= 9; $i++) {
            $user = $users[($i - 1) % count($users)];
            $layanan = $layanans[($i - 1) % count($layanans)];
            $berat = ($i % 4) + 2; // 2 s.d. 5 kg/pcs
            $subtotal = $berat * $layanan->harga;
            $pakaiVoucher = $berat >= $voucher->min_berat;
            $diskon = $pakaiVoucher ? ($subtotal * $voucher->nilai_diskon) / 100 : 0;
            $totalHarga = $subtotal - $diskon;

            $pesanan = Pesanan::firstOrCreate(
                ['kode_pesanan' => 'ECL-DUMMY-00' . $i],
                [
                    'user_id' => $user->id,
                    'voucher_id' => $pakaiVoucher ? $voucher->id : null,
                    'tanggal_pesan' => now()->subDays(10 - $i),
                    'status_pesanan' => $statuses[($i - 1) % count($statuses)],
                    'diskon' => $diskon,
                    'total_harga' => $totalHarga,
                    'catatan' => 'Pesanan simulasi #' . $i . ' - pisahkan pakaian putih.',
                ]
            );

            DetailPesanan::firstOrCreate(
                [
                    'pesanan_id' => $pesanan->id,
                    'layanan_id' => $layanan->id,
                ],
                [
                    'berat' => $berat,
                    'subtotal' => $subtotal,
                ]
            );
        }
    }
}
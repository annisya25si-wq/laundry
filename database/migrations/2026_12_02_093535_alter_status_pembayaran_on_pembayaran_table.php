<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status_pembayaran ENUM('belum_bayar', 'menunggu_verifikasi', 'lunas', 'ditolak') NOT NULL DEFAULT 'belum_bayar'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status_pembayaran ENUM('menunggu_verifikasi', 'lunas', 'ditolak') NOT NULL DEFAULT 'menunggu_verifikasi'");
    }
};
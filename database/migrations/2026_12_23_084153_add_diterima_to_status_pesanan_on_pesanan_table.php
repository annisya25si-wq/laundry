<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('pesanan', 'status_pesanan')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->enum('status_pesanan', ['menunggu', 'diterima', 'diproses', 'selesai', 'diambil'])
                      ->default('menunggu')
                      ->after('total_harga');
            });
        } else {
            DB::statement("ALTER TABLE pesanan MODIFY status_pesanan ENUM('menunggu','diterima','diproses','selesai','diambil') DEFAULT 'menunggu'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pesanan', 'status_pesanan')) {
            DB::statement("ALTER TABLE pesanan MODIFY status_pesanan ENUM('menunggu','diproses','selesai','diambil') DEFAULT 'menunggu'");
        }
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voucher', function (Blueprint $table) {
            if (!Schema::hasColumn('voucher', 'layanan_id')) {
                $table->foreignId('layanan_id')->nullable()->after('id')->constrained('layanan')->nullOnDelete();
            }
            if (!Schema::hasColumn('voucher', 'hari_berlaku')) {
                $table->string('hari_berlaku')->nullable()->after('layanan_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('voucher', function (Blueprint $table) {
            if (Schema::hasColumn('voucher', 'layanan_id')) {
                $table->dropForeign(['layanan_id']);
                $table->dropColumn('layanan_id');
            }
            if (Schema::hasColumn('voucher', 'hari_berlaku')) {
                $table->dropColumn('hari_berlaku');
            }
        });
    }
};
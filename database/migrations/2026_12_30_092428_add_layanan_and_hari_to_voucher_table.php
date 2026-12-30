public function up(): void
{
    Schema::table('voucher', function (Blueprint $table) {
        $table->foreignId('layanan_id')->nullable()->constrained('layanan')->nullOnDelete();
        $table->string('hari_berlaku')->nullable(); // contoh isi: "senin,selasa,rabu"
    });
}

public function down(): void
{
    Schema::table('voucher', function (Blueprint $table) {
        $table->dropForeign(['layanan_id']);
        $table->dropColumn(['layanan_id', 'hari_berlaku']);
    });
}
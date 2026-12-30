public function up(): void
{
    Schema::table('voucher', function (Blueprint $table) {
        if (!Schema::hasColumn('voucher', 'layanan_id')) {
            $table->foreignId('layanan_id')->nullable()->after('status')->constrained('layanan')->nullOnDelete();
        }
        if (!Schema::hasColumn('voucher', 'hari_berlaku')) {
            $table->string('hari_berlaku')->nullable()->after('layanan_id');
        }
    });
}

public function down(): void
{
    Schema::table('voucher', function (Blueprint $table) {
        $table->dropForeign(['layanan_id']);
        $table->dropColumn(['layanan_id', 'hari_berlaku']);
    });
}
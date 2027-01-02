<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'voucher';

    protected $fillable = [
        'kode_voucher',
        'tipe_diskon',
        'nilai_diskon',
        'min_berat',
        'tanggal_berakhir',
        'kuota',
        'kuota_terpakai',
        'status',
        'layanan_id',
        'hari_berlaku',
        'min_transaksi',
        'khusus_pelanggan_baru',
        'min_transaksi_selesai',
    ];

    protected $casts = [
        'khusus_pelanggan_baru' => 'boolean',
        'tanggal_berakhir' => 'date',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'voucher_id');
    }
}
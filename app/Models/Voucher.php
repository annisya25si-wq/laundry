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
    'layanan_id',    // tambahkan ini
    'hari_berlaku',  // tambahkan ini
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
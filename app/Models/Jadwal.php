<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'kode_kelas',
        'kode_voucher',
        'nomor_rekening_siswa',
        'bank_siswa',
        'asal_organisasi',
        'alamat',
        'peserta',
        'tanggal',
        'pic',
        'rekening_pic',
        'bank_pic',
        'no_telpon_pic',
        'instruktur',
        'rekening_instruktur',
        'bank_instruktur',
        'no_telpon_instruktur',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
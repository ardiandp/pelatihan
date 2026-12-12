<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataInstruktur extends Model
{
    protected $table = 'data_instruktur';

    protected $fillable = [
        'email',
        'nama_lengkap',
        'nik',
        'nama_bank',
        'no_rekening',
        'tanggal_mulai_pelatihan',
        'tanggal_selesai_pelatihan',
        'peran',
        'verifikasi',
        'upload_ktp',
        'upload_npwp',
        'upload_buku_tabungan',
    ];

    protected $casts = [
        'tanggal_mulai_pelatihan' => 'date',
        'tanggal_selesai_pelatihan' => 'date',
    ];
}

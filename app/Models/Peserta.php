<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';

    protected $fillable = [
        // Identitas peserta
        'nama',
        'no_hp_wa',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'alamat',

        // Pendidikan
        'pendidikan_terakhir',
        'no_ijasah',
        'scan_ijazah_sma',

        // Dokumen
        'foto_ktp',
        'scan_siap_kerja',

        // Kesediaan dan keikutsertaan
        'bersedia_ikut_pelatihan',
        'join_group_wa',

        // Verifikasi
        'verifikasi',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'bersedia_ikut_pelatihan' => 'boolean',
        'join_group_wa' => 'boolean',
    ];
}

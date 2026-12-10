<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapKegiatan extends Model
{
    protected $table = 'rekap_kegiatan';

    protected $fillable = [
        // Informasi Kegiatan
        'program_pelatihan',
        'pic_bpkk_bbpk',
        'lokasi',
        'asal_organisasi',

        // Informasi Instruktur
        'nama_instruktur',
        'jp',
        'tanggal_mulai_pelatihan',
        'tanggal_selesai_pelatihan',

        // Identitas dan Rekening
        'nik',
        'npwp',
        'nomor_rekening',
        'bank',

        // Perhitungan Honorarium
        'jumlah_instruktur',
        'harga_sat',
        'jumlah',
        'pph_21',
        'jumlah_diterima',

        // Status Pengajuan
        'status_pengajuan',
    ];

    protected $casts = [
        'jp' => 'integer',
        'jumlah_instruktur' => 'integer',

        'harga_sat' => 'decimal:2',
        'jumlah' => 'decimal:2',
        'pph_21' => 'decimal:2',
        'jumlah_diterima' => 'decimal:2',

        'tanggal_mulai_pelatihan' => 'date',
        'tanggal_selesai_pelatihan' => 'date',
    ];
}

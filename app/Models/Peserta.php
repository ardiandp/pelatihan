<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    //
    use HasFactory;

     protected $table = 'calon_peserta_pelatihan';

    protected $fillable = [
        'nama',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'pendidikan_terakhir',
        'nomor_hp',
        'email',
        'alamat',
        'ijazah',
        'verifikasi',
    ];
}

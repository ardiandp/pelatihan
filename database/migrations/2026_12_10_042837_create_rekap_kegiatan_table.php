
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kegiatan', function (Blueprint $table) {
            $table->id();

            // Informasi Kegiatan
            $table->string('program_pelatihan');
            $table->string('pic_bpkk_bbpk');
            $table->string('lokasi');
            $table->string('asal_organisasi');

            // Informasi Instruktur
            $table->string('nama_instruktur');
            $table->integer('jp')->default(0);
            $table->date('tanggal_mulai_pelatihan');
            $table->date('tanggal_selesai_pelatihan');

            // Identitas dan Rekening
            $table->string('nik', 16);
            $table->string('npwp', 30)->nullable();
            $table->string('nomor_rekening', 50)->nullable();
            $table->string('bank', 100)->nullable();

            // Perhitungan Honorarium
            $table->integer('jumlah_instruktur')->default(1);
            $table->decimal('harga_sat', 15, 2)->default(0);
            $table->decimal('jumlah', 15, 2)->default(0);
            $table->decimal('pph_21', 15, 2)->default(0);
            $table->decimal('jumlah_diterima', 15, 2)->default(0);

            // Status Pengajuan
            $table->string('status_pengajuan')->default('Draft');

            $table->timestamps();

            // Index pencarian dan filter
            $table->index('program_pelatihan', 'idx_rekap_program');
            $table->index('nama_instruktur', 'idx_rekap_instruktur');
            $table->index('nik', 'idx_rekap_nik');
            $table->index('status_pengajuan', 'idx_rekap_status');

            // Index gabungan tanggal dengan nama pendek
            $table->index(
                [
                    'tanggal_mulai_pelatihan',
                    'tanggal_selesai_pelatihan',
                ],
                'idx_rekap_tanggal'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kegiatan');
    }
};

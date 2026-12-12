<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_instruktur', function (Blueprint $table) {
            $table->id();
            // Identitas
            $table->string('email', 150)->index();
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16)->index();

            // Informasi rekening
            $table->string('nama_bank', 100)->nullable();
            $table->string('no_rekening', 50)->nullable();

            // Periode pelatihan
            $table->date('tanggal_mulai_pelatihan');
            $table->date('tanggal_selesai_pelatihan');

            // Peran
            $table->enum('peran', ['Instruktur', 'PIC']);
            $table->enum('verifikasi', ['Pending', 'Diterima', 'Ditolak'])->default('Pending');

            // Dokumen administrasi (path file)
            $table->string('upload_ktp')->nullable();
            $table->string('upload_npwp')->nullable();
            $table->string('upload_buku_tabungan')->nullable();

            $table->timestamps();

            // Index untuk pencarian dan filter
            $table->index(['peran', 'tanggal_mulai_pelatihan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_instruktur');
    }
};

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
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            // Identitas peserta
            $table->string('nama', 150);
            $table->string('no_hp_wa', 20);
            $table->string('nik', 16)->index();
            $table->string('tempat_lahir', 100)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('email', 150)->nullable();
            $table->text('alamat')->nullable();

            // Pendidikan
            $table->string('pendidikan_terakhir', 50)->nullable();
            $table->string('no_ijasah', 100)->nullable();
            $table->string('scan_ijazah_sma')->nullable();
            $table->string('foto_ktp')->nullable();
            $table->string('scan_siap_kerja')->nullable();

            // Kesediaan dan keikutsertaan
            $table->boolean('bersedia_ikut_pelatihan')->default(false);
            $table->boolean('join_group_wa')->default(false);
            $table->string('verifikasi', 20)->default('Pending'); // Pending, Diterima, Ditolak

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};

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
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas')->index();
            $table->string('kode_voucher')->nullable();
            $table->string('nomor_rekening_siswa', 50)->nullable();
            $table->string('bank_siswa', 100)->nullable();
            $table->string('asal_organisasi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('peserta')->nullable();
            $table->date('tanggal');
            $table->string('pic')->nullable();
            $table->string('rekening_pic', 50)->nullable();
            $table->string('bank_pic', 100)->nullable();
            $table->string('no_telpon_pic', 20)->nullable();
            $table->string('instruktur')->nullable();
            $table->string('rekening_instruktur', 50)->nullable();
            $table->string('bank_instruktur', 100)->nullable();
            $table->string('no_telpon_instruktur', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar permission berdasarkan modul existing
        $permissions = [
            // Dashboard
            ['nama' => 'Dashboard', 'slug' => 'dashboard.view', 'modul' => 'dashboard'],

            // Calon Peserta Pelatihan
            ['nama' => 'Lihat Calon Peserta', 'slug' => 'calon-peserta-pelatihan.view', 'modul' => 'calon-peserta-pelatihan'],
            ['nama' => 'Tambah Calon Peserta', 'slug' => 'calon-peserta-pelatihan.create', 'modul' => 'calon-peserta-pelatihan'],
            ['nama' => 'Edit Calon Peserta', 'slug' => 'calon-peserta-pelatihan.update', 'modul' => 'calon-peserta-pelatihan'],
            ['nama' => 'Hapus Calon Peserta', 'slug' => 'calon-peserta-pelatihan.delete', 'modul' => 'calon-peserta-pelatihan'],

            // Data Instruktur
            ['nama' => 'Lihat Instruktur', 'slug' => 'data-instruktur.view', 'modul' => 'data-instruktur'],
            ['nama' => 'Tambah Instruktur', 'slug' => 'data-instruktur.create', 'modul' => 'data-instruktur'],
            ['nama' => 'Edit Instruktur', 'slug' => 'data-instruktur.update', 'modul' => 'data-instruktur'],
            ['nama' => 'Hapus Instruktur', 'slug' => 'data-instruktur.delete', 'modul' => 'data-instruktur'],
            ['nama' => 'Lihat Dokumen Instruktur', 'slug' => 'data-instruktur.document.view', 'modul' => 'data-instruktur'],

            // Jadwal
            ['nama' => 'Lihat Jadwal', 'slug' => 'jadwal.view', 'modul' => 'jadwal'],
            ['nama' => 'Tambah Jadwal', 'slug' => 'jadwal.create', 'modul' => 'jadwal'],
            ['nama' => 'Edit Jadwal', 'slug' => 'jadwal.update', 'modul' => 'jadwal'],
            ['nama' => 'Hapus Jadwal', 'slug' => 'jadwal.delete', 'modul' => 'jadwal'],

            // Rekap Kegiatan
            ['nama' => 'Lihat Rekap Kegiatan', 'slug' => 'rekap-kegiatan.view', 'modul' => 'rekap-kegiatan'],
            ['nama' => 'Tambah Rekap Kegiatan', 'slug' => 'rekap-kegiatan.create', 'modul' => 'rekap-kegiatan'],
            ['nama' => 'Edit Rekap Kegiatan', 'slug' => 'rekap-kegiatan.update', 'modul' => 'rekap-kegiatan'],
            ['nama' => 'Hapus Rekap Kegiatan', 'slug' => 'rekap-kegiatan.delete', 'modul' => 'rekap-kegiatan'],

            // Honorarium
            ['nama' => 'Lihat Honorarium', 'slug' => 'honorarium.view', 'modul' => 'honorarium'],
            ['nama' => 'Hitung Honorarium', 'slug' => 'honorarium.calculate', 'modul' => 'honorarium'],
            ['nama' => 'Edit Honorarium', 'slug' => 'honorarium.update', 'modul' => 'honorarium'],

            // Pengajuan
            ['nama' => 'Lihat Pengajuan', 'slug' => 'pengajuan.view', 'modul' => 'pengajuan'],
            ['nama' => 'Ajukan Pembayaran', 'slug' => 'pengajuan.submit', 'modul' => 'pengajuan'],
            ['nama' => 'Verifikasi', 'slug' => 'pengajuan.verify', 'modul' => 'pengajuan'],
            ['nama' => 'Setujui', 'slug' => 'pengajuan.approve', 'modul' => 'pengajuan'],
            ['nama' => 'Tolak', 'slug' => 'pengajuan.reject', 'modul' => 'pengajuan'],

            // Pembayaran
            ['nama' => 'Lihat Pembayaran', 'slug' => 'pembayaran.view', 'modul' => 'pembayaran'],
            ['nama' => 'Tambah Pembayaran', 'slug' => 'pembayaran.create', 'modul' => 'pembayaran'],
            ['nama' => 'Edit Pembayaran', 'slug' => 'pembayaran.update', 'modul' => 'pembayaran'],

            // Reports
            ['nama' => 'Reports Operasional', 'slug' => 'reports.operasional', 'modul' => 'reports'],
            ['nama' => 'Reports Keuangan', 'slug' => 'reports.keuangan', 'modul' => 'reports'],

            // Audit
            ['nama' => 'Lihat Audit', 'slug' => 'audit.view', 'modul' => 'audit'],

            // Settings
            ['nama' => 'Settings Manage', 'slug' => 'settings.manage', 'modul' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['nama'],
                    'guard_name' => 'web',
                    'module' => $permission['modul'],
                ]
            );
        }
    }
}

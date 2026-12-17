<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CalonPesertaPelatihanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataInstrukturController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\RekapKegiatanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/daftar-peserta-pelatihan', [HomeController::class, 'daftarPesertaPelatihan'])
    ->name('daftar-peserta-pelatihan');
Route::post('/home/store-peserta', [HomeController::class, 'storePeserta'])
    ->name('home-store-peserta');
Route::get('input-data-peserta', [PesertaController::class, 'inputData'])->name('input-data-peserta');
Route::post('input-data-peserta', [PesertaController::class, 'savepeserta'])->name('input-data-peserta.store');
// Pendaftaran instruktur / PIC
Route::get('/daftar-instruktur', [HomeController::class, 'daftarInstruktur'])
    ->name('home.daftar-instruktur');

Route::post('/daftar-instruktur', [HomeController::class, 'storeInstruktur'])
    ->name('home-store-instruktur');

Route::get('/list-jadwal', [HomeController::class, 'listJadwal'])
    ->name('list-jadwal');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::resource('users', UserController::class)->except('show');

    // Calon Peserta Pelatihan Routes
    Route::get('calon-peserta-pelatihan/export', [CalonPesertaPelatihanController::class, 'export'])
        ->name('calon-peserta-pelatihan.export');
    Route::get('calon-peserta-pelatihan/template', [CalonPesertaPelatihanController::class, 'template'])
        ->name('calon-peserta-pelatihan.template');
    Route::post('calon-peserta-pelatihan/import', [CalonPesertaPelatihanController::class, 'import'])
        ->name('calon-peserta-pelatihan.import');
    Route::resource('calon-peserta-pelatihan', CalonPesertaPelatihanController::class);
    Route::get('jadwal/export', [JadwalController::class, 'export'])
        ->name('jadwal.export');
    Route::get('jadwal/template', [JadwalController::class, 'template'])
        ->name('jadwal.template');
    Route::post('jadwal/import', [JadwalController::class, 'import'])
        ->name('jadwal.import');
    Route::resource('jadwal', JadwalController::class);

    // Data Instruktur Routes
    Route::get('data-instruktur/export', [DataInstrukturController::class, 'export'])
        ->name('data-instruktur.export');
    Route::get('data-instruktur/template', [DataInstrukturController::class, 'template'])
        ->name('data-instruktur.template');
    Route::post('data-instruktur/import', [DataInstrukturController::class, 'import'])
        ->name('data-instruktur.import');

    // Route Peserta
    Route::get('peserta', [PesertaController::class, 'index'])->name('peserta.index');
    Route::get('peserta/create', [PesertaController::class, 'create'])->name('peserta.create');
    Route::post('peserta', [PesertaController::class, 'store'])->name('peserta.store');
    Route::get('peserta/export', [PesertaController::class, 'export'])
        ->name('peserta.export');
    Route::get('peserta/template', [PesertaController::class, 'template'])
        ->name('peserta.template');
    Route::post('peserta/import', [PesertaController::class, 'import'])
        ->name('peserta.import');

    Route::get('peserta/{id}', [PesertaController::class, 'show'])->name('peserta.show');
    Route::get('peserta/{id}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
    Route::put('peserta/{id}', [PesertaController::class, 'update'])->name('peserta.update');
    Route::delete('peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

    Route::get('/peserta/{peserta}/dokumen/{field}',
        [PesertaController::class, 'dokumen']
    )->name('peserta.dokumen');

    // Route untuk mengunduh dokumen
    Route::get(
        'data-instruktur/{dataInstruktur}/document/{field}',
        [DataInstrukturController::class, 'downloadDocument']
    )->name('data-instruktur.document');

    Route::get('/data-instruktur/{id}/dokumen/{jenis}',
        [DataInstrukturController::class, 'lihatDokumen']
    )->name('data-instruktur.dokumen');

    Route::resource('data-instruktur', DataInstrukturController::class);
    Route::resource('rekap-kegiatan', RekapKegiatanController::class);
});

// RBAC Routes
Route::middleware('auth')->group(function () {
    Route::resource('roles', RoleController::class)->except('show');
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
});


@extends('layouts.admin')

@section('title', 'Edit Peserta')

@section('heading', 'Edit Peserta')

@section('breadcrumb', 'Edit Peserta')

@section('content')

<div class="card">

    {{-- Header --}}
    <div class="card-header">
        <h3 class="card-title fw-semibold">
            <i class="bi bi-pencil-square me-2"></i>
            Form Edit Peserta Pelatihan
        </h3>
    </div>

    <form action="{{ route('peserta.update', $peserta->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- Notifikasi Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">

                    <strong>Periksa kembali data yang dimasukkan.</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>
            @endif

            {{-- Identitas Peserta --}}
            <h5 class="fw-semibold mb-3">
                <i class="bi bi-person-vcard me-2"></i>
                Identitas Peserta
            </h5>

            <div class="row">

                {{-- Nama --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $peserta->nama) }}"
                           placeholder="Masukkan nama lengkap"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- NIK --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIK</label>

                    <input type="text"
                           name="nik"
                           maxlength="16"
                           class="form-control @error('nik') is-invalid @enderror"
                           value="{{ old('nik', $peserta->nik) }}"
                           placeholder="Masukkan 16 digit NIK">

                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tempat Lahir --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>

                    <input type="text"
                           name="tempat_lahir"
                           class="form-control @error('tempat_lahir') is-invalid @enderror"
                           value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}"
                           placeholder="Masukkan tempat lahir">

                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control @error('tanggal_lahir') is-invalid @enderror"
                           value="{{ old('tanggal_lahir', $peserta->tanggal_lahir ? \Carbon\Carbon::parse(str_replace('/', '-', $peserta->tanggal_lahir))->format('Y-m-d') : '') }}">

                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pendidikan --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pendidikan Terakhir</label>

                    <select name="pendidikan_terakhir"
                            class="form-select @error('pendidikan_terakhir') is-invalid @enderror">

                        <option value="">-- Pilih Pendidikan --</option>

                        @foreach (['SMA', 'SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}"
                                {{ old('pendidikan_terakhir', $peserta->pendidikan_terakhir) == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach

                    </select>

                    @error('pendidikan_terakhir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- Informasi Kontak --}}
            <h5 class="fw-semibold mb-3">
                <i class="bi bi-telephone me-2"></i>
                Informasi Kontak
            </h5>

            <div class="row">

                {{-- Nomor HP --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor HP</label>

                    <input type="text"
                           name="nomor_hp"
                           class="form-control @error('nomor_hp') is-invalid @enderror"
                           value="{{ old('nomor_hp', $peserta->nomor_hp) }}"
                           placeholder="Contoh: 081234567890">

                    @error('nomor_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $peserta->email) }}"
                           placeholder="nama@email.com">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="col-12 mb-3">
                    <label class="form-label">Alamat Lengkap</label>

                    <textarea name="alamat"
                              rows="3"
                              class="form-control @error('alamat') is-invalid @enderror"
                              placeholder="Masukkan alamat lengkap">{{ old('alamat', $peserta->alamat) }}</textarea>

                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- Dokumen --}}
            <h5 class="fw-semibold mb-3">
                <i class="bi bi-file-earmark-text me-2"></i>
                Dokumen Persyaratan
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Upload Ijazah Baru</label>

                    <input type="file"
                           name="ijazah"
                           class="form-control @error('ijazah') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted d-block mt-1">
                        Format PDF, JPG, JPEG, PNG. Maksimal 5 MB.
                    </small>

                    @error('ijazah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    {{-- Dokumen Lama --}}
                    <div class="mt-3">

                        <label class="form-label">
                            Dokumen Ijazah Saat Ini
                        </label>

                        @if ($peserta->ijazah)

                            <div>
                                <a href="{{ asset('storage/' . $peserta->ijazah) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-file-earmark-pdf me-1"></i>
                                    Lihat Ijazah Lama

                                </a>
                            </div>

                        @else

                            <div>
                                <span class="badge text-bg-secondary">
                                    Belum ada dokumen
                                </span>
                            </div>

                        @endif

                    </div>

                </div>

            </div>

            <hr>

            {{-- Verifikasi --}}
            <h5 class="fw-semibold mb-3">
                <i class="bi bi-shield-check me-2"></i>
                Verifikasi Peserta
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Status Verifikasi
                        <span class="text-danger">*</span>
                    </label>

                    <select name="verifikasi"
                            class="form-select @error('verifikasi') is-invalid @enderror"
                            required>

                        @foreach (['Pending', 'Diterima', 'Ditolak'] as $status)
                            <option value="{{ $status }}"
                                {{ old('verifikasi', $peserta->verifikasi ?? 'Pending') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>

                    @error('verifikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="card-footer d-flex justify-content-between">

            <a href="{{ route('peserta.index') }}"
               class="btn btn-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali

            </a>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-save me-1"></i>
                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

@stop

@section('css')
<style>
    .form-label {
        font-weight: 600;
        font-size: 13px;
    }

    .card hr {
        margin: 20px 0;
        opacity: .15;
    }
</style>
@stop

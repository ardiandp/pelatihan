
@extends('layouts.admin')

@section('title', 'Tambah Peserta')
@section('heading', 'Tambah Peserta')
@section('breadcrumb', 'Tambah Peserta')

@section('content')

<div class="card">

    {{-- Header --}}
    <div class="card-header">
        <h3 class="card-title fw-semibold">
            <i class="bi bi-person-plus me-2"></i>
            Form Pendaftaran Peserta
        </h3>
    </div>

    <form action="{{ route('peserta.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="card-body">

            {{-- Notifikasi Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <strong>Terjadi kesalahan. Silakan periksa kembali data berikut:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Tutup">
                    </button>
                </div>
            @endif

            {{-- 1. IDENTITAS PESERTA --}}
            <div class="section-title">
                <i class="bi bi-person-vcard me-2"></i>
                Identitas Peserta
            </div>

            <div class="row">

                {{-- Nama --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap"
                           maxlength="150"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor HP --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nomor HP / WhatsApp <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="no_hp_wa"
                           value="{{ old('no_hp_wa') }}"
                           class="form-control @error('no_hp_wa') is-invalid @enderror"
                           placeholder="Contoh: 081234567890"
                           maxlength="20"
                           required>

                    @error('no_hp_wa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- NIK --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        NIK <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nik"
                           value="{{ old('nik') }}"
                           class="form-control @error('nik') is-invalid @enderror"
                           placeholder="Masukkan 16 digit NIK"
                           maxlength="16"
                           minlength="16"
                           required>

                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tempat Lahir --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tempat Lahir</label>

                    <input type="text"
                           name="tempat_lahir"
                           value="{{ old('tempat_lahir') }}"
                           class="form-control @error('tempat_lahir') is-invalid @enderror"
                           placeholder="Contoh: Jakarta"
                           maxlength="100">

                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Lahir</label>

                    <input type="date"
                           name="tanggal_lahir"
                           value="{{ old('tanggal_lahir') }}"
                           class="form-control @error('tanggal_lahir') is-invalid @enderror">

                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat Email</label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com"
                           maxlength="150">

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
                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 2. PENDIDIKAN --}}
            <div class="section-title">
                <i class="bi bi-mortarboard me-2"></i>
                Informasi Pendidikan
            </div>

            <div class="row">

                {{-- Pendidikan Terakhir --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pendidikan Terakhir</label>

                    <select name="pendidikan_terakhir"
                            class="form-select @error('pendidikan_terakhir') is-invalid @enderror">

                        <option value="">-- Pilih Pendidikan --</option>

                        @foreach (['SD', 'SMP', 'SMA', 'SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}"
                                {{ old('pendidikan_terakhir') == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach

                    </select>

                    @error('pendidikan_terakhir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor Ijazah --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Ijazah</label>

                    <input type="text"
                           name="no_ijasah"
                           value="{{ old('no_ijasah') }}"
                           class="form-control @error('no_ijasah') is-invalid @enderror"
                           placeholder="Masukkan nomor ijazah"
                           maxlength="100">

                    @error('no_ijasah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 3. DOKUMEN --}}
            <div class="section-title">
                <i class="bi bi-file-earmark-text me-2"></i>
                Dokumen Persyaratan
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Format dokumen yang diperbolehkan: PDF, JPG, JPEG, dan PNG.
                Ukuran maksimal masing-masing file 5 MB.
            </div>

            <div class="row">

                {{-- Foto KTP --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Foto KTP
                    </label>

                    <input type="file"
                           name="foto_ktp"
                           class="form-control @error('foto_ktp') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    @error('foto_ktp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Scan Siap Kerja --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Scan Siap Kerja
                    </label>

                    <input type="file"
                           name="scan_siap_kerja"
                           class="form-control @error('scan_siap_kerja') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    @error('scan_siap_kerja')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Scan Ijazah --}}
                <div class="col-md-4 mb-3">
                    <label class="form-label">
                        Scan Ijazah SMA
                    </label>

                    <input type="file"
                           name="scan_ijazah_sma"
                           class="form-control @error('scan_ijazah_sma') is-invalid @enderror"
                           accept=".pdf,.jpg,.jpeg,.png">

                    @error('scan_ijazah_sma')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 4. KESEDIAAN PESERTA --}}
            <div class="section-title">
                <i class="bi bi-clipboard-check me-2"></i>
                Konfirmasi Kesediaan Peserta
            </div>

            <div class="row">

                {{-- Kesediaan Pelatihan --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Bersedia Mengikuti Pelatihan Selama 2 Hari?
                        <span class="text-danger">*</span>
                    </label>

                    <select name="bersedia_ikut_pelatihan"
                            class="form-select @error('bersedia_ikut_pelatihan') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Jawaban --</option>

                        <option value="1"
                            {{ old('bersedia_ikut_pelatihan') === '1' ? 'selected' : '' }}>
                            Ya, Bersedia
                        </option>

                        <option value="0"
                            {{ old('bersedia_ikut_pelatihan') === '0' ? 'selected' : '' }}>
                            Tidak Bersedia
                        </option>

                    </select>

                    @error('bersedia_ikut_pelatihan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                {{-- Join Group WA --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Bersedia Bergabung ke Grup WhatsApp?
                        <span class="text-danger">*</span>
                    </label>

                    <select name="join_group_wa"
                            class="form-select @error('join_group_wa') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Jawaban --</option>

                        <option value="1"
                            {{ old('join_group_wa') === '1' ? 'selected' : '' }}>
                            Ya, Bersedia
                        </option>

                        <option value="0"
                            {{ old('join_group_wa') === '0' ? 'selected' : '' }}>
                            Tidak Bersedia
                        </option>

                    </select>

                    @error('join_group_wa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            {{-- Status Verifikasi --}}
            <div class="alert alert-warning mb-0">
                <div class="d-flex align-items-center">

                    <i class="bi bi-clock-history fs-4 me-3"></i>

                    <div>
                        <strong>Status Verifikasi: Pending</strong>
                        <div class="small">
                            Status akan ditetapkan otomatis setelah data peserta disimpan.
                        </div>
                    </div>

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
                Simpan Peserta
            </button>

        </div>

    </form>

</div>

@stop

@section('css')
<style>

    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        color: var(--bs-body-color);
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
    }

    .card hr {
        margin: 22px 0;
        opacity: .15;
    }

    .form-control,
    .form-select {
        font-size: 14px;
    }

</style>
@stop

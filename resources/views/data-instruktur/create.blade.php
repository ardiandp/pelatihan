
@extends('layouts.admin')

@section('title', 'Tambah Instruktur/PIC')
@section('heading', 'Tambah Instruktur/PIC')
@section('breadcrumb', 'Data Instruktur / Tambah')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Form Tambah Instruktur/PIC</h3>
    </div>

    <form action="{{ route('data-instruktur.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="card-body">

            {{-- Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 1. Informasi Identitas --}}
            <h5 class="text-primary mb-3">
                <i class="bi bi-person-vcard"></i>
                Informasi Identitas
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_lengkap"
                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                           value="{{ old('nama_lengkap') }}"
                           placeholder="Masukkan nama lengkap"
                           required>

                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        NIK <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nik"
                           maxlength="16"
                           class="form-control @error('nik') is-invalid @enderror"
                           value="{{ old('nik') }}"
                           placeholder="Masukkan 16 digit NIK"
                           required>

                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Peran <span class="text-danger">*</span>
                    </label>

                    <select name="peran"
                            class="form-select @error('peran') is-invalid @enderror"
                            required>

                        <option value="">-- Pilih Peran --</option>

                        <option value="Instruktur"
                            @selected(old('peran') == 'Instruktur')>
                            Instruktur
                        </option>

                        <option value="PIC"
                            @selected(old('peran') == 'PIC')>
                            PIC
                        </option>

                    </select>

                    @error('peran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 2. Informasi Rekening --}}
            <h5 class="text-primary mb-3">
                <i class="bi bi-bank"></i>
                Informasi Rekening
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Bank</label>

                    <input type="text"
                           name="nama_bank"
                           class="form-control @error('nama_bank') is-invalid @enderror"
                           value="{{ old('nama_bank') }}"
                           placeholder="Contoh: BCA, BRI, Mandiri">

                    @error('nama_bank')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening</label>

                    <input type="text"
                           name="no_rekening"
                           class="form-control @error('no_rekening') is-invalid @enderror"
                           value="{{ old('no_rekening') }}"
                           placeholder="Masukkan nomor rekening">

                    @error('no_rekening')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 3. Periode Pelatihan --}}
            <h5 class="text-primary mb-3">
                <i class="bi bi-calendar-event"></i>
                Periode Pelatihan
            </h5>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Tanggal Mulai Pelatihan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_mulai_pelatihan"
                           class="form-control @error('tanggal_mulai_pelatihan') is-invalid @enderror"
                           value="{{ old('tanggal_mulai_pelatihan') }}"
                           required>

                    @error('tanggal_mulai_pelatihan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        Tanggal Selesai Pelatihan
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="tanggal_selesai_pelatihan"
                           class="form-control @error('tanggal_selesai_pelatihan') is-invalid @enderror"
                           value="{{ old('tanggal_selesai_pelatihan') }}"
                           required>

                    @error('tanggal_selesai_pelatihan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr>

            {{-- 4. Upload Dokumen --}}
            <h5 class="text-primary mb-3">
                <i class="bi bi-file-earmark-lock"></i>
                Dokumen Pendukung
            </h5>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Format file yang diperbolehkan: PDF, JPG, JPEG, PNG.
                Ukuran maksimal 5 MB untuk setiap dokumen.
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Upload KTP</label>

                    <input type="file"
                           name="upload_ktp"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_ktp') is-invalid @enderror">

                    @error('upload_ktp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Upload NPWP</label>

                    <input type="file"
                           name="upload_npwp"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_npwp') is-invalid @enderror">

                    @error('upload_npwp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Upload Buku Tabungan</label>

                    <input type="file"
                           name="upload_buku_tabungan"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_buku_tabungan') is-invalid @enderror">

                    @error('upload_buku_tabungan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

        </div>

        {{-- Tombol Aksi --}}
        <div class="card-footer">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Simpan Data
            </button>

            <a href="{{ route('data-instruktur.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>

    </form>
</div>

@endsection

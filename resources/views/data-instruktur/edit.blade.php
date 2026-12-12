
@extends('layouts.admin')

@section('title', 'Edit Instruktur/PIC')
@section('heading', 'Edit Instruktur/PIC')
@section('breadcrumb', 'Data Instruktur / Edit')

@section('content')

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Form Edit Instruktur/PIC</h3>
    </div>

    <form action="{{ route('data-instruktur.update', $dataInstruktur->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- Informasi Validasi --}}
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
                           value="{{ old('nama_lengkap', $dataInstruktur->nama_lengkap) }}"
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
                           value="{{ old('email', $dataInstruktur->email) }}"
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
                           value="{{ old('nik', $dataInstruktur->nik) }}"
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
                            @selected(old('peran', $dataInstruktur->peran) == 'Instruktur')>
                            Instruktur
                        </option>

                        <option value="PIC"
                            @selected(old('peran', $dataInstruktur->peran) == 'PIC')>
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
                           value="{{ old('nama_bank', $dataInstruktur->nama_bank) }}"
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
                           value="{{ old('no_rekening', $dataInstruktur->no_rekening) }}">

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

    {{-- Tanggal Mulai Pelatihan --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">
            Tanggal Mulai Pelatihan
            <span class="text-danger">*</span>
        </label>

        <input type="date"
               name="tanggal_mulai_pelatihan"
               class="form-control @error('tanggal_mulai_pelatihan') is-invalid @enderror"
               value="{{ old('tanggal_mulai_pelatihan', $dataInstruktur->tanggal_mulai_pelatihan?->format('Y-m-d')) }}"
               required>

        @error('tanggal_mulai_pelatihan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tanggal Selesai Pelatihan --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">
            Tanggal Selesai Pelatihan
            <span class="text-danger">*</span>
        </label>

        <input type="date"
               name="tanggal_selesai_pelatihan"
               class="form-control @error('tanggal_selesai_pelatihan') is-invalid @enderror"
               value="{{ old('tanggal_selesai_pelatihan', $dataInstruktur->tanggal_selesai_pelatihan?->format('Y-m-d')) }}"
               required>

        @error('tanggal_selesai_pelatihan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Verifikasi --}}
    <div class="col-md-4 mb-3">
        <label class="form-label">
            Verifikasi
            <span class="text-danger">*</span>
        </label>

        <select name="verifikasi"
                class="form-select @error('verifikasi') is-invalid @enderror"
                required>

            <option value="Pending"
                {{ old('verifikasi', $dataInstruktur->verifikasi ?? 'Pending') == 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Diterima"
                {{ old('verifikasi', $dataInstruktur->verifikasi ?? 'Pending') == 'Diterima' ? 'selected' : '' }}>
                Diterima
            </option>

            <option value="Ditolak"
                {{ old('verifikasi', $dataInstruktur->verifikasi ?? 'Pending') == 'Ditolak' ? 'selected' : '' }}>
                Ditolak
            </option>

        </select>

        @error('verifikasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

            <hr>

            {{-- 4. Dokumen Pendukung --}}
            <h5 class="text-primary mb-3">
                <i class="bi bi-file-earmark-lock"></i>
                Dokumen Pendukung
            </h5>

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Upload dokumen baru hanya jika ingin mengganti dokumen lama.
                Format PDF, JPG, JPEG, PNG. Maksimal 5 MB.
            </div>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">KTP</label>

                    <input type="file"
                           name="upload_ktp"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_ktp') is-invalid @enderror">

                    @error('upload_ktp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-2 small">
                        @if ($dataInstruktur->upload_ktp)
                            <span class="text-success">
                                <i class="bi bi-check-circle"></i>
                                Dokumen sudah tersedia.
                            </span>
                        @else
                            <span class="text-muted">Belum ada dokumen.</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">NPWP</label>

                    <input type="file"
                           name="upload_npwp"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_npwp') is-invalid @enderror">

                    @error('upload_npwp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-2 small">
                        @if ($dataInstruktur->upload_npwp)
                            <span class="text-success">
                                <i class="bi bi-check-circle"></i>
                                Dokumen sudah tersedia.
                            </span>
                        @else
                            <span class="text-muted">Belum ada dokumen.</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Buku Tabungan</label>

                    <input type="file"
                           name="upload_buku_tabungan"
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="form-control @error('upload_buku_tabungan') is-invalid @enderror">

                    @error('upload_buku_tabungan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-2 small">
                        @if ($dataInstruktur->upload_buku_tabungan)
                            <span class="text-success">
                                <i class="bi bi-check-circle"></i>
                                Dokumen sudah tersedia.
                            </span>
                        @else
                            <span class="text-muted">Belum ada dokumen.</span>
                        @endif
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Data
            </button>

            <a href="{{ route('data-instruktur.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>

    </form>
</div>

@endsection

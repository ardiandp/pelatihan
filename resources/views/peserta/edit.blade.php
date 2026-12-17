
@extends('layouts.admin')

@section('title', 'Edit Peserta')
@section('heading', 'Edit Data Peserta')
@section('breadcrumb', 'Peserta / Edit')

@section('content')

<div class="container-fluid">

    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-pencil-square me-2"></i>
                Form Edit Peserta
            </h3>
        </div>

        <form action="{{ route('peserta.update', $peserta->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali input Anda.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- IDENTITAS PESERTA --}}
                <h5 class="section-title">
                    <i class="bi bi-person-vcard me-2"></i>
                    Identitas Peserta
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $peserta->nama) }}"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text"
                               name="no_hp_wa"
                               class="form-control @error('no_hp_wa') is-invalid @enderror"
                               value="{{ old('no_hp_wa', $peserta->no_hp_wa) }}"
                               required>
                        @error('no_hp_wa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIK <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nik"
                               class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik', $peserta->nik) }}"
                               minlength="16"
                               maxlength="16"
                               required>
                        @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $peserta->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text"
                               name="tempat_lahir"
                               class="form-control"
                               value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control"
                               value="{{ old('tanggal_lahir', $peserta->tanggal_lahir?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3">{{ old('alamat', $peserta->alamat) }}</textarea>
                    </div>
                </div>

                <hr>

                {{-- PENDIDIKAN --}}
                <h5 class="section-title">
                    <i class="bi bi-mortarboard me-2"></i>
                    Pendidikan
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pendidikan Terakhir</label>
                        @php
                            $pendidikan = [
                                'SD', 'SMP', 'SMA', 'SMK',
                                'D1', 'D2', 'D3', 'D4',
                                'S1', 'S2', 'S3'
                            ];
                        @endphp

                        <select name="pendidikan_terakhir" class="form-select">
                            <option value="">-- Pilih Pendidikan --</option>
                            @foreach ($pendidikan as $item)
                                <option value="{{ $item }}"
                                    {{ old('pendidikan_terakhir', $peserta->pendidikan_terakhir) == $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Ijazah</label>
                        <input type="text"
                               name="no_ijasah"
                               class="form-control"
                               value="{{ old('no_ijasah', $peserta->no_ijasah) }}">
                    </div>
                </div>

                <hr>

                {{-- DOKUMEN --}}
                <h5 class="section-title">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Dokumen Peserta
                </h5>

                <div class="alert alert-info">
                    Kosongkan pilihan file jika tidak ingin mengganti dokumen yang sudah diunggah.
                    Format yang diperbolehkan: JPG, JPEG, PNG, PDF. Maksimal 5 MB per file.
                </div>

                @php
                    $dokumen = [
                        'foto_ktp' => 'Foto KTP',
                        'scan_siap_kerja' => 'Scan Kartu Siap Kerja',
                        'scan_ijazah_sma' => 'Scan Ijazah SMA',
                    ];
                @endphp

                <div class="row">
                    @foreach ($dokumen as $field => $label)
                        <div class="col-md-4 mb-3">
                            <label class="form-label">{{ $label }}</label>

                            @if ($peserta->$field)
                                <div class="small text-success mb-2">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Dokumen sudah diunggah.
                                </div>
                            @else
                                <div class="small text-muted mb-2">
                                    Belum ada dokumen.
                                </div>
                            @endif

                            <input type="file"
                                   name="{{ $field }}"
                                   class="form-control @error($field) is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.pdf">

                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <hr>

                {{-- KESEDIAAN --}}
                <h5 class="section-title">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Kesediaan dan Keikutsertaan
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Bersedia Mengikuti Pelatihan?
                        </label>

                        <select name="bersedia_ikut_pelatihan" class="form-select" required>
                            <option value="1"
                                {{ old('bersedia_ikut_pelatihan', (int) $peserta->bersedia_ikut_pelatihan) == 1 ? 'selected' : '' }}>
                                Ya, Bersedia
                            </option>
                            <option value="0"
                                {{ old('bersedia_ikut_pelatihan', (int) $peserta->bersedia_ikut_pelatihan) == 0 ? 'selected' : '' }}>
                                Tidak Bersedia
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Sudah Bergabung Grup WhatsApp?
                        </label>

                        <select name="join_group_wa" class="form-select" required>
                            <option value="1"
                                {{ old('join_group_wa', (int) $peserta->join_group_wa) == 1 ? 'selected' : '' }}>
                                Ya, Sudah Bergabung
                            </option>
                            <option value="0"
                                {{ old('join_group_wa', (int) $peserta->join_group_wa) == 0 ? 'selected' : '' }}>
                                Belum Bergabung
                            </option>
                        </select>
                    </div>
                </div>

                <hr>

                {{-- VERIFIKASI --}}
                <h5 class="section-title">
                    <i class="bi bi-shield-check me-2"></i>
                    Status Verifikasi
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status Verifikasi</label>

                        <select name="verifikasi"
                                class="form-select"
                                required>
                            <option value="Pending"
                                {{ old('verifikasi', $peserta->verifikasi) == 'Pending' ? 'selected' : '' }}>
                                Pending
                            </option>
                            <option value="Diterima"
                                {{ old('verifikasi', $peserta->verifikasi) == 'Diterima' ? 'selected' : '' }}>
                                Diterima
                            </option>
                            <option value="Ditolak"
                                {{ old('verifikasi', $peserta->verifikasi) == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>
                </div>

            </div>

            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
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

</div>

@stop

@section('css')
<style>
    .section-title {
        font-size: 1.05rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #343a40;
    }

    .form-label {
        font-weight: 600;
    }
</style>
@stop

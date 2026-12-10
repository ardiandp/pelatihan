 @extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('heading', 'Edit Jadwal Pelatihan')
@section('breadcrumb', 'Edit Jadwal')

@section('content')

<form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- INFORMASI JADWAL --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Jadwal</h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Kelas <span class="text-danger">*</span></label>
                    <input type="text" name="kode_kelas"
                        class="form-control @error('kode_kelas') is-invalid @enderror"
                        value="{{ old('kode_kelas', $jadwal->kode_kelas) }}" required>
                    @error('kode_kelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Voucher</label>
                    <input type="text" name="kode_voucher" class="form-control"
                        value="{{ old('kode_voucher', $jadwal->kode_voucher) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pelatihan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal"
                        class="form-control @error('tanggal') is-invalid @enderror"
                        value="{{ old('tanggal', $jadwal->tanggal?->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jumlah Peserta</label>
                    <input type="text" name="peserta" class="form-control"
                        value="{{ old('peserta', $jadwal->peserta) }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Asal Organisasi</label>
                    <input type="text" name="asal_organisasi" class="form-control"
                        value="{{ old('asal_organisasi', $jadwal->asal_organisasi) }}">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Alamat Pelaksanaan</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $jadwal->alamat) }}</textarea>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI PIC --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi PIC / Penanggung Jawab</h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama PIC</label>
                    <input type="text" name="pic" class="form-control"
                        value="{{ old('pic', $jadwal->pic) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon PIC</label>
                    <input type="text" name="no_telpon_pic" class="form-control"
                        value="{{ old('no_telpon_pic', $jadwal->no_telpon_pic) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Bank PIC</label>
                    <input type="text" name="bank_pic" class="form-control"
                        value="{{ old('bank_pic', $jadwal->bank_pic) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening PIC</label>
                    <input type="text" name="rekening_pic" class="form-control"
                        value="{{ old('rekening_pic', $jadwal->rekening_pic) }}">
                </div>

            </div>
        </div>
    </div>

    {{-- REKENING PESERTA --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Rekening Siswa / Peserta</h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Bank</label>
                    <input type="text" name="bank_siswa" class="form-control"
                        value="{{ old('bank_siswa', $jadwal->bank_siswa) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening</label>
                    <input type="text" name="nomor_rekening_siswa" class="form-control"
                        value="{{ old('nomor_rekening_siswa', $jadwal->nomor_rekening_siswa) }}">
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI INSTRUKTUR --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Informasi Instruktur</h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Instruktur</label>
                    <input type="text" name="instruktur" class="form-control"
                        value="{{ old('instruktur', $jadwal->instruktur) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon Instruktur</label>
                    <input type="text" name="no_telpon_instruktur" class="form-control"
                        value="{{ old('no_telpon_instruktur', $jadwal->no_telpon_instruktur) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Bank Instruktur</label>
                    <input type="text" name="bank_instruktur" class="form-control"
                        value="{{ old('bank_instruktur', $jadwal->bank_instruktur) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Rekening Instruktur</label>
                    <input type="text" name="rekening_instruktur" class="form-control"
                        value="{{ old('rekening_instruktur', $jadwal->rekening_instruktur) }}">
                </div>

            </div>
        </div>
    </div>

    {{-- TOMBOL --}}
    <div class="card">
        <div class="card-body d-flex justify-content-end gap-2">

            <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Jadwal
            </button>

        </div>
    </div>

</form>

@endsection
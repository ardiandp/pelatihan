@extends('layouts.admin')

@section('title', 'Detail Calon Peserta')
@section('heading', 'Detail Calon Peserta')
@section('breadcrumb', 'Detail Peserta')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="card-title">{{ $calonPesertaPelatihan->nama }}</h2>
            <a href="{{ route('calon-peserta-pelatihan.edit', $calonPesertaPelatihan) }}" class="btn btn-primary">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit Data
            </a>
        </div>
        <dl class="card-body row mb-0">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->nama }}</dd>

            <dt class="col-sm-3">NIK</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->nik }}</dd>

            <dt class="col-sm-3">Tempat, Tanggal Lahir</dt>
            <dd class="col-sm-9">
                {{ $calonPesertaPelatihan->tempat_lahir }},
                {{ $calonPesertaPelatihan->tanggal_lahir->format('d/m/Y') }}
            </dd>

            <dt class="col-sm-3">Pendidikan Terakhir</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->pendidikan_terakhir }}</dd>

            <dt class="col-sm-3">Nomor HP</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->nomor_hp }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->email }}</dd>

            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->alamat }}</dd>

            <dt class="col-sm-3">Ijazah</dt>
            <dd class="col-sm-9">{{ $calonPesertaPelatihan->ijazah ?: 'Tidak ada' }}</dd>
        </dl>
        <div class="card-footer">
            <a href="{{ route('calon-peserta-pelatihan.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Daftar
            </a>
        </div>
    </div>
@endsection

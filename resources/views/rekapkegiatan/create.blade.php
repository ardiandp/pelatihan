@extends('layouts.admin')

@section('title', 'Tambah Rekap Kegiatan')
@section('heading', 'Tambah Rekap Kegiatan')
@section('breadcrumb', 'Rekap Kegiatan / Tambah')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Rekap Kegiatan</h3>
    </div>

    <form action="{{ route('rekap-kegiatan.store') }}" method="POST">
        @csrf
        @include('rekapkegiatan._form', [
            'rekapKegiatan' => null,
            'submitLabel' => 'Simpan Data',
        ])
    </form>
</div>
@endsection

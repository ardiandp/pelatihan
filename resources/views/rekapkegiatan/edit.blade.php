@extends('layouts.admin')

@section('title', 'Edit Rekap Kegiatan')
@section('heading', 'Edit Rekap Kegiatan')
@section('breadcrumb', 'Rekap Kegiatan / Edit')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Rekap Kegiatan</h3>
    </div>

    <form action="{{ route('rekap-kegiatan.update', $rekapKegiatan) }}" method="POST">
        @csrf
        @method('PUT')
        @include('rekapkegiatan._form', [
            'rekapKegiatan' => $rekapKegiatan,
            'submitLabel' => 'Update Data',
        ])
    </form>
</div>
@endsection

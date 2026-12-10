@extends('layouts.admin')

@section('title', 'Tambah Calon Peserta')
@section('heading', 'Tambah Calon Peserta')
@section('breadcrumb', 'Tambah Peserta')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Data Calon Peserta</h2>
        </div>
        <form action="{{ route('calon-peserta-pelatihan.store') }}" method="POST">
            @csrf
            @include('calon_peserta_pelatihan._form')
        </form>
    </div>
@endsection

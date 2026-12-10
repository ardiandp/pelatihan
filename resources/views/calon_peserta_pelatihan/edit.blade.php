@extends('layouts.admin')

@section('title', 'Edit Calon Peserta')
@section('heading', 'Edit Calon Peserta')
@section('breadcrumb', 'Edit Peserta')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Data Calon Peserta</h2>
        </div>
        <form action="{{ route('calon-peserta-pelatihan.update', $calonPesertaPelatihan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('calon_peserta_pelatihan._form')
        </form>
    </div>
@endsection

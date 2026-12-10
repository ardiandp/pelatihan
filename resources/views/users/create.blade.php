@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('heading', 'Tambah Pengguna')
@section('breadcrumb', 'Tambah Pengguna')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Informasi Pengguna</h2>
        </div>
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            @include('users._form')
        </form>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('heading', 'Edit Pengguna')
@section('breadcrumb', 'Edit Pengguna')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Informasi Pengguna</h2>
        </div>
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            @include('users._form')
        </form>
    </div>
@endsection

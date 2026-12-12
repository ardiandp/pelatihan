@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Permission</h3>
    </div>
    <!-- /.card-header -->
    <form action="{{ route('permissions.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Nama Permission</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Modul</label>
                <input type="text" name="module" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Permission</button>
            <a href="{{ route('permissions.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
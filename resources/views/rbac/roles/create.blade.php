@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Role</h3>
    </div>
    <!-- /.card-header -->
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <div class="form-group">
                <label>Permission</label>
                <div id="permission-grid">
                    @foreach ($permissions as $module => $perms)
                    <div class="permission-module">
                        <strong>{{ ucfirst($module) }}</strong>
                        @foreach ($perms as $permission)
                        <div class="permission-checkbox">
                            <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" id="perm-{{ $permission->id }}">
                            <label for="perm-{{ $permission->id }}">{{ $permission->name }}</label>
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
                <small class="form-text text-muted">Centang permission untuk atribusi ke role ini.</small>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan Role</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Role: {{ $role->name }}</h3>
    </div>
    <!-- /.card-header -->
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Nama Role</label>
                <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control">{{ $role->description }}</textarea>
            </div>
            <div class="form-group">
                <label>Permission</label>
                <div id="permission-grid">
                    @foreach ($allPermissions as $module => $perms)
                    <div class="permission-module">
                        <strong>{{ ucfirst($module) }}</strong>
                        @foreach ($perms as $permission)
                        <div class="permission-checkbox">
                            <input type="checkbox" name="permission_ids[]" value="{{ $permission->id }}" id="perm-{{ $permission->id }}" {{ in_array($permission->id, $permissions) ? 'checked' : '' }}>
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
            <button type="submit" class="btn btn-primary">Perbarui Role</button>
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
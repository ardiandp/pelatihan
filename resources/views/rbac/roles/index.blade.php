@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Role</h3>
        <a href="{{ route('roles.create') }}" class="btn btn-primary float-end">
            <i class="fas fa-plus"></i> Tambah Role
        </a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Role</th>
                    <th>Deskripsi</th>
                    <th>User</th>
                    <th>Permission</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $role->name }}</td>
                    <td>{{ $role->description ?? '-' }}</td>
                    <td>{{ $role->users->count() }}</td>
                    <td>
                        @if($role->permissions->count())
                            @foreach($role->permissions as $perm)
                                <span class="badge badge-primary">{{ $perm->name }}</span>
                            @endforeach
                        @else
                            <span class="badge badge-secondary">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $role->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('roles.show', $role->id) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            @can('roles.delete')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus role ini?')">Hapus</button>
                            @endcan>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $roles->links() }}
    </div>
</div>
@endsection
@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Role: {{ $role->name }}</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama Role</dt>
            <dd class="col-sm-9">{{ $role->name }}</dd>
            
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $role->description ?? '-' }}</dd>
            
            <dt class="col-sm-3">User</dt>
            <dd class="col-sm-9">
                @if($role->users->isNotEmpty)
                    @foreach($role->users as $user)
                        <a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a>
                        @if($loop->last)
                            @else,
                        @endforeach
                    @else
                        Tidak ada user
                    @endif
                @endif
            </dd>
            
            <dt class="col-sm-3">Permission</dt>
            <dd class="col-sm-9">
                @if($role->permissions->isNotEmpty)
                    @foreach($role->permissions as $perm)
                        <span class="badge badge-primary me-1">{{ $perm->name }}</span>
                    @endforeach
                @else
                    <span class="badge badge-secondary">Tidak ada permission</span>
                @endif
            </dd>
            
            <dt class="col-sm-3">Dibuat Pada</dt>
            <dd class="col-sm-9">{{ $role->created_at->format('d M Y H:i') }}</dd>
        </dl>
    </div>
    <!-- /.card-body -->
</div>
@endsection
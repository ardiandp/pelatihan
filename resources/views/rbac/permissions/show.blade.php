@extends('layouts.adminlte')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Permission: {{ $permission->name }}</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Nama Permission</dt>
            <dd class="col-sm-9">{{ $permission->name }}</dd>
            
            <dt class="col-sm-3">Slug</dt>
            <dd class="col-sm-9">{{ $permission->slug }}</dd>
            
            <dt class="col-sm-3">Modul</dt>
            <dd class="col-sm-9">{{ $permission->module }}</dd>
            
            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $permission->description ?? '-' }}</dd>
        </dl>
    </div>
    <!-- /.card-body -->
</div>
@endsection
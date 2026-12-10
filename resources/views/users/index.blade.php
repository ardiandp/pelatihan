@extends('layouts.admin')

@section('title', 'Daftar Pengguna')
@section('heading', 'Pengguna')
@section('breadcrumb', 'Daftar Pengguna')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h2 class="card-title">Daftar Pengguna</h2>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <form action="{{ route('users.index') }}" method="GET" class="d-flex gap-2">
                        <label class="visually-hidden" for="search">Cari pengguna</label>
                        <input id="search" name="search" type="search" class="form-control"
                            value="{{ $search }}" placeholder="Cari nama atau email">
                        <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    </form>
                    <a href="{{ route('users.create') }}" class="btn btn-primary text-nowrap">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Pengguna
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">#</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Dibuat</th>
                        <th scope="col" class="text-end pe-3">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="ps-3">{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit
                                </a>
                                @if (! $user->is(auth()->user()))
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1" aria-hidden="true"></i>Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-4">
                                Tidak ada pengguna yang cocok.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($users->hasPages())
            <div class="card-footer">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection

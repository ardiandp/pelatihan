@extends('layouts.admin')

@section('title', 'Calon Peserta Pelatihan')
@section('heading', 'Calon Peserta Pelatihan')
@section('breadcrumb', 'Calon Peserta Pelatihan')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="card-title">Daftar Calon Peserta</h2>
            <a href="{{ route('calon-peserta-pelatihan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Peserta
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">#</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NIK</th>
                        <th scope="col">Email</th>
                        <th scope="col">Nomor HP</th>
                        <th scope="col">Tempat, Tanggal Lahir</th>
                        <th scope="col" class="text-end pe-3">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($calonPesertaPelatihans as $calon)
                        <tr>
                            <td class="ps-3">{{ $calonPesertaPelatihans->firstItem() + $loop->index }}</td>
                            <td>{{ $calon->nama }}</td>
                            <td>{{ $calon->nik }}</td>
                            <td>{{ $calon->email }}</td>
                            <td>{{ $calon->nomor_hp }}</td>
                            <td>{{ $calon->tempat_lahir }}, {{ $calon->tanggal_lahir->format('d/m/Y') }}</td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('calon-peserta-pelatihan.show', $calon) }}"
                                    class="btn btn-sm btn-outline-secondary" aria-label="Lihat {{ $calon->nama }}">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('calon-peserta-pelatihan.edit', $calon) }}"
                                    class="btn btn-sm btn-outline-primary" aria-label="Edit {{ $calon->nama }}">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form action="{{ route('calon-peserta-pelatihan.destroy', $calon) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data peserta ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        aria-label="Hapus {{ $calon->nama }}">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary py-4">
                                Belum ada data calon peserta pelatihan.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($calonPesertaPelatihans->hasPages())
            <div class="card-footer">
                {{ $calonPesertaPelatihans->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

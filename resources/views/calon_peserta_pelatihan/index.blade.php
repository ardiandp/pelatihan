@extends('layouts.admin')

@section('title', 'Calon Peserta Pelatihan')
@section('heading', 'Calon Peserta Pelatihan')
@section('breadcrumb', 'Calon Peserta Pelatihan')

@section('content')
    @if ($errors->has('file') || $errors->has('import_errors'))
        <div class="alert alert-danger alert-dismissible" role="alert">
            <h5 class="alert-heading mb-1">Import data gagal</h5>
            <ul class="mb-0 ps-3">
                @foreach ($errors->get('file') as $message)
                    <li>{{ $message }}</li>
                @endforeach
                @foreach ($errors->get('import_errors') as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title mb-0">Daftar Calon Peserta</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('calon-peserta-pelatihan.template') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>Template Import
                </a>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importCalonPesertaModal">
                    <i class="bi bi-upload me-1" aria-hidden="true"></i>Import Data
                </button>
                <a href="{{ route('calon-peserta-pelatihan.export') }}" class="btn btn-outline-primary">
                    <i class="bi bi-download me-1" aria-hidden="true"></i>Export Data
                </a>
                <a href="{{ route('calon-peserta-pelatihan.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Peserta
                </a>
            </div>
        </div>
        {{-- Form Pencarian --}}
        <form action="{{ route('calon-peserta-pelatihan.index') }}" method="GET" class="px-3 pt-3">
            <div class="row g-2">
                <div class="col-md-8">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama, NIK, atau email..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('calon-peserta-pelatihan.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="calon-peserta-pelatihan-table" class="table table-striped align-middle mb-0">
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
                            <td>{{ $calon->tempat_lahir }}, {{ $calon->tanggal_lahir }}</td>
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

    <div class="modal fade" id="importCalonPesertaModal" tabindex="-1" aria-labelledby="importCalonPesertaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('calon-peserta-pelatihan.import') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importCalonPesertaModalLabel">Import Data Calon Peserta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-body-secondary small mb-3">
                        Gunakan template resmi agar urutan dan nama kolom sesuai dengan database:
                        <code>nama</code> wajib diisi; kolom lainnya opsional. Semua nilai selain nama disimpan sebagai
                        teks apa adanya, tanpa validasi format.
                    </p>
                    <div class="mb-3">
                        <a href="{{ route('calon-peserta-pelatihan.template') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>Unduh Template (.xlsx)
                        </a>
                    </div>
                    <div class="mb-0">
                        <label for="import_file" class="form-label">Pilih File (.xlsx atau .csv)</label>
                        <input id="import_file" name="file" type="file" accept=".xlsx,.csv"
                            class="form-control @error('file') is-invalid @enderror" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-upload me-1" aria-hidden="true"></i>Proses Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        new Tabulator('#calon-peserta-pelatihan-table', {});
    </script>
@endsection

 @extends('layouts.admin')

@section('title', 'Jadwal Pelatihan')
@section('heading', 'Jadwal Pelatihan')
@section('breadcrumb', 'Jadwal')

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
        <h3 class="card-title mb-0">Daftar Jadwal Pelatihan</h3>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('jadwal.template') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-arrow-down me-1"></i>Template Import
            </a>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importJadwalModal">
                <i class="bi bi-upload me-1"></i>Import Data
            </button>
            <a href="{{ route('jadwal.export') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-download me-1"></i>Export Data
            </a>
            <a href="{{ route('calon-peserta-pelatihan.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-person-vcard"></i> Calon Peserta Pelatihan
            </a>
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- Form Pencarian --}}
        <form action="{{ route('jadwal.index') }}" method="GET" class="mb-3">
            <div class="row g-2">

                <div class="col-md-8">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode kelas, kode voucher, asal organisasi, peserta, PIC, atau instruktur..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('jadwal.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Informasi jumlah data --}}
        <div class="mb-3 text-muted">
            Menampilkan {{ $jadwal->firstItem() ?? 0 }}
            sampai {{ $jadwal->lastItem() ?? 0 }}
            dari {{ $jadwal->total() }} jadwal
        </div>

        <div class="table-responsive">
            <table id="jadwal-table" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Tanggal</th>
                        <th>Kode Kelas</th>
                        <th>Kode Voucher</th>
                        <th>Asal Organisasi</th>
                        <th>Peserta</th>
                        <th>PIC</th>
                        <th>Instruktur</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td>
                                {{ $jadwal->firstItem() + $loop->index }}
                            </td>

                            <td>
                                {{ $item->tanggal?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->kode_kelas }}
                                </span>
                            </td>

                            <td>{{ $item->kode_voucher ?? '-' }}</td>

                            <td>{{ $item->asal_organisasi ?? '-' }}</td>

                            <td>{{ $item->peserta ?? '-' }}</td>

                            <td>
                                <strong>{{ $item->pic ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $item->no_telpon_pic ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <strong>{{ $item->instruktur ?? '-' }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $item->no_telpon_instruktur ?? '-' }}
                                </small>
                            </td>

                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('jadwal.show', $item->id) }}"
                                       class="btn btn-info"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('jadwal.edit', $item->id) }}"
                                       class="btn btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('jadwal.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada data jadwal pelatihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $jadwal->links() }}
        </div>

    </div>
</div>

<div class="modal fade" id="importJadwalModal" tabindex="-1" aria-labelledby="importJadwalModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('jadwal.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="importJadwalModalLabel">Import Data Jadwal Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-body-secondary small mb-3">
                    Gunakan template resmi agar seluruh kolom sesuai dengan database <code>jadwal</code>
                    (<code>kode_kelas</code> dan <code>tanggal</code> format <code>YYYY-MM-DD</code> wajib diisi,
                    kolom lainnya opsional).
                </p>
                <div class="mb-3">
                    <a href="{{ route('jadwal.template') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>Unduh Template (.xlsx)
                    </a>
                </div>
                <div class="mb-0">
                    <label for="import_jadwal_file" class="form-label">Pilih File (.xlsx atau .csv)</label>
                    <input id="import_jadwal_file" name="file" type="file" accept=".xlsx,.csv"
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
    new Tabulator('#jadwal-table', {});
</script>

@endsection

@extends('layouts.admin')

@section('title', 'Data Instruktur/PIC')
@section('heading', 'Data Instruktur/PIC')
@section('breadcrumb', 'Data Instruktur')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title">Daftar Instruktur dan PIC</h3>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('data-instruktur.template') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-file-earmark-arrow-down me-1"></i>Template Import
            </a>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importDataInstrukturModal">
                <i class="bi bi-upload me-1"></i>Import Data
            </button>
            <a href="{{ route('data-instruktur.export') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-download me-1"></i>Export Data
            </a>
            <a href="{{ route('calon-peserta-pelatihan.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-person-vcard"></i> Calon Peserta Pelatihan
            </a>
            <a href="{{ route('data-instruktur.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- Form Pencarian dan Filter --}}
        <form action="{{ route('data-instruktur.index') }}" method="GET" class="mb-3">
            <div class="row g-2">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama, email, atau NIK..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="peran" class="form-select">
                        <option value="">Semua Peran</option>
                        <option value="Instruktur"
                            @selected(request('peran') == 'Instruktur')>
                            Instruktur
                        </option>
                        <option value="PIC"
                            @selected(request('peran') == 'PIC')>
                            PIC
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('data-instruktur.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>

            </div>
        </form>

        {{-- Informasi Jumlah Data --}}
        <div class="mb-3 text-muted">
            Menampilkan {{ $dataInstruktur->firstItem() ?? 0 }}
            sampai {{ $dataInstruktur->lastItem() ?? 0 }}
            dari {{ $dataInstruktur->total() }} data
        </div>

        {{-- Tabel Data --}}
        <div class="table-responsive">
            <table id="data-instruktur-table" class="table table-bordered table-striped table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>NIK</th>
                        <th>Peran</th>
                        <th>Nama Bank</th>
                        <th>No. Rekening</th>
                        <th>Periode Pelatihan</th>
                        <th>Verifikasi</th>
                        <th>Dokumen</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dataInstruktur as $item)
                        <tr>
                            <td>
                                {{ $dataInstruktur->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $item->nama_lengkap }}</strong>
                            </td>

                            <td>{{ $item->email }}</td>

                            <td>{{ $item->nik }}</td>

                            <td>
                                @if ($item->peran == 'Instruktur')
                                    <span class="badge bg-primary">
                                        Instruktur
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        PIC
                                    </span>
                                @endif
                            </td>

                            <td>{{ $item->nama_bank ?? '-' }}</td>

                            <td>{{ $item->no_rekening ?? '-' }}</td>
                            <td>{{ $item->verifikasi }}</td>

                            <td>
                                {{ $item->tanggal_mulai_pelatihan?->format('d-m-Y') ?? '-' }}
                                <br>
                                <small class="text-muted">
                                    s.d.
                                    {{ $item->tanggal_selesai_pelatihan?->format('d-m-Y') ?? '-' }}
                                </small>
                            </td>

                            <td>
                               <small>
    KTP:
    @if ($item->upload_ktp)
        <a href="{{ route('data-instruktur.dokumen', [$item->id, 'ktp']) }}"
           target="_blank"
           class="text-primary text-decoration-none">
            <i class="bi bi-file-earmark-pdf"></i> Ada (Lihat)
        </a>
    @else
        <span class="text-danger">Belum</span>
    @endif

    <br>

    NPWP:
    @if ($item->upload_npwp)
        <a href="{{ route('data-instruktur.dokumen', [$item->id, 'npwp']) }}"
           target="_blank"
           class="text-primary text-decoration-none">
            <i class="bi bi-file-earmark-pdf"></i> Ada (Lihat)
        </a>
    @else
        <span class="text-danger">Belum</span>
    @endif

    <br>

    Buku Tabungan:
    @if ($item->upload_buku_tabungan)
        <a href="{{ route('data-instruktur.dokumen', [$item->id, 'buku-tabungan']) }}"
           target="_blank"
           class="text-primary text-decoration-none">
            <i class="bi bi-file-earmark-pdf"></i> Ada (Lihat)
        </a>
    @else
        <span class="text-danger">Belum</span>
    @endif
</small>
                            </td>

                            <td>
                                <div class="btn-group btn-group-sm">

                                    <a href="{{ route('data-instruktur.show', $item->id) }}"
                                       class="btn btn-info"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('data-instruktur.edit', $item->id) }}"
                                       class="btn btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('data-instruktur.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                            <td colspan="10" class="text-center text-muted py-4">
                                Belum ada data instruktur/PIC.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $dataInstruktur->links() }}
        </div>

    </div>
</div>

<script>
    new Tabulator('#data-instruktur-table', {});
</script>

<div class="modal fade" id="importDataInstrukturModal" tabindex="-1" aria-labelledby="importDataInstrukturModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('data-instruktur.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="importDataInstrukturModalLabel">Import Data Instruktur/PIC</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-body-secondary small mb-3">
                    Gunakan template resmi agar seluruh kolom sesuai dengan database <code>data_instruktur</code>
                    (<code>email</code>, <code>nama_lengkap</code>, <code>nik</code>, <code>tanggal_mulai_pelatihan</code>,
                    <code>tanggal_selesai_pelatihan</code>, dan <code>peran</code> wajib diisi,
                    kolom lainnya opsional).
                </p>
                <div class="mb-3">
                    <a href="{{ route('data-instruktur.template') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-arrow-down me-1" aria-hidden="true"></i>Unduh Template (.xlsx)
                    </a>
                </div>
                <div class="mb-0">
                    <label for="import_data_instruktur_file" class="form-label">Pilih File (.xlsx atau .csv)</label>
                    <input id="import_data_instruktur_file" name="file" type="file" accept=".xlsx,.csv"
                        class="form-control " required>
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

@endsection

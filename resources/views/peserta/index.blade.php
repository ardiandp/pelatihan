
@extends('layouts.admin')

@section('title', 'Data Peserta')
@section('heading', 'Data Peserta')
@section('breadcrumb', 'Data Peserta')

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

    {{-- Header --}}
    <div class="card-header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h3 class="card-title fw-semibold mb-1">
                    <i class="bi bi-people me-2"></i>
                    Daftar Peserta Pelatihan
                </h3>

                <div class="text-muted small mt-2">
                    Pengelolaan data calon peserta pelatihan
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">

                <span class="badge text-bg-primary px-3 py-2">
                    Total: {{ $peserta->total() }} Peserta
                </span>

                <a href="{{ route('peserta.template') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i>
                    Template Import
                </a>

                <button type="button"
                        class="btn btn-success btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#importPesertaModal">
                    <i class="bi bi-upload me-1"></i>
                    Import Data
                </button>

                <a href="{{ route('peserta.export') }}"
                   class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download me-1"></i>
                    Export Data
                </a>

                <a href="{{ route('input-data-peserta') }}"
                   class="btn btn-outline-info btn-sm">
                    <i class="bi bi-clipboard-input me-1"></i>
                    Input Data
                </a>

                <a href="{{ route('peserta.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus me-1"></i>
                    Tambah Peserta
                </a>

            </div>

        </div>
    </div>

    {{-- Body --}}
    <div class="card-body">

        {{-- Pencarian --}}
        <form action="{{ route('peserta.index') }}" method="GET" class="mb-3">

            <div class="row align-items-end">

                <div class="col-md-5 col-lg-4">

                    <label for="search" class="form-label">
                        Cari Peserta
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="search"
                               name="search"
                               id="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Nama, NIK, email, nomor HP...">

                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>

                        @if(request('search'))
                            <a href="{{ route('peserta.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        </form>

        {{-- Informasi jumlah data --}}
        <div class="d-flex justify-content-between align-items-center mb-2">

            <small class="text-muted">
                Menampilkan
                {{ $peserta->firstItem() ?? 0 }}
                sampai
                {{ $peserta->lastItem() ?? 0 }}
                dari
                {{ $peserta->total() }} data
            </small>

        </div>

        {{-- Tabel --}}
        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover align-middle w-100">

                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 55px;">No.</th>
                        <th style="min-width: 180px;">Nama</th>
                        <th style="min-width: 150px;">NIK</th>
                        <th style="min-width: 130px;">Tempat Lahir</th>
                        <th style="min-width: 120px;">Tanggal Lahir</th>
                        <th style="min-width: 140px;">Pendidikan</th>
                        <th style="min-width: 140px;">Nomor HP</th>
                        <th style="min-width: 200px;">Email</th>
                        <th style="min-width: 250px;">Alamat</th>
                        <th class="text-center" style="min-width: 110px;">Ijazah</th>
                        <th class="text-center" style="min-width: 120px;">Verifikasi</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($peserta as $item)

                        @php
                            $status = trim((string) ($item->verifikasi ?? 'Pending'));
                            $statusNormalized = strtolower($status);

                            if (in_array($statusNormalized, [
                                'diterima',
                                'terverifikasi',
                                'diverifikasi',
                                'verified',
                                'ya',
                                '1',
                                'true'
                            ], true)) {
                                $badgeClass = 'success';
                                $statusLabel = $status;
                            } elseif (in_array($statusNormalized, [
                                'ditolak',
                                'rejected'
                            ], true)) {
                                $badgeClass = 'danger';
                                $statusLabel = $status;
                            } else {
                                $badgeClass = 'warning';
                                $statusLabel = $status ?: 'Pending';
                            }
                        @endphp

                        <tr>

                            {{-- Nomor --}}
                            <td class="text-center">
                                {{ $peserta->firstItem() + $loop->index }}
                            </td>

                            {{-- Nama --}}
                            <td>
                                <span class="fw-semibold">
                                           <a href="{{ route('peserta.show', $item->id) }}" class="btn btn-outline-info btn-sm">
                                             {{ $item->nama }}   
                                            </a>
                                </span>
                            </td>

                            {{-- NIK --}}
                            <td class="text-nowrap">
                                {{ $item->nik ?: '-' }}
                            </td>

                            {{-- Tempat Lahir --}}
                            <td>
                                {{ $item->tempat_lahir ?: '-' }}
                            </td>

                            {{-- Tanggal Lahir --}}
                            <td class="text-nowrap">
                                {{ $item->tanggal_lahir ?: '-' }}
                            </td>

                            {{-- Pendidikan --}}
                            <td>
                                {{ $item->pendidikan_terakhir ?: '-' }}
                            </td>

                            {{-- Nomor HP --}}
                            <td class="text-nowrap">
                                {{ $item->no_hp_wa ?: '-' }}
                            </td>

                            {{-- Email --}}
                            <td>
                                <span class="text-break">
                                    {{ $item->email ?: '-' }}
                                </span>
                            </td>

                            {{-- Alamat --}}
                            <td>
                                <div class="alamat-cell">
                                    {{ $item->alamat ?: '-' }}
                                </div>
                            </td>

                            {{-- Ijazah --}}
                            <td class="text-center">

                                @if ($item->scan_ijazah_sma)

                                    <a href="{{ route('peserta.dokumen', [
                                            'peserta' => $item->id,
                                            'field' => 'scan_ijazah_sma'
                                        ]) }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-eye me-1"></i>
                                        Lihat Dokumen

                                    </a>

                                @else

                                    <span class="text-muted small">
                                        Belum ada
                                    </span>

                                @endif

                            </td>

                            {{-- Verifikasi --}}
                            <td class="text-center">

                                <span class="badge text-bg-{{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>

                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('peserta.show', $item->id) }}" class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('peserta.edit', $item->id) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('peserta.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus peserta ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="11" class="text-center py-4">

                                <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>

                                <span class="text-muted">
                                    @if(request('search'))
                                        Data peserta tidak ditemukan.
                                    @else
                                        Belum ada data peserta pelatihan.
                                    @endif
                                </span>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($peserta->hasPages())

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-4">

                <div class="text-muted small mb-2">
                    Halaman {{ $peserta->currentPage() }}
                    dari {{ $peserta->lastPage() }}
                </div>

                <div>
                    {{ $peserta->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>

            </div>

        @endif

    </div>

</div>

<div class="modal fade" id="importPesertaModal" tabindex="-1" aria-labelledby="importPesertaModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('peserta.import') }}" method="POST" enctype="multipart/form-data"
            class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="importPesertaModalLabel">Import Data Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-body-secondary small mb-3">
                    Gunakan template resmi agar urutan dan nama kolom sesuai dengan database:
                    nama, no_hp_wa, nik, bersedia_ikut_pelatihan, dan join_group_wa wajib diisi; kolom
                    lainnya opsional.
                </p>
                <div class="mb-3">
                    <a href="{{ route('peserta.template') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-arrow-down me-1"></i>Unduh Template (.xlsx)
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
                    <i class="bi bi-upload me-1"></i>Proses Import
                </button>
            </div>
        </form>
    </div>
</div>

@stop

@section('css')
<style>

    .table th {
        font-size: 13px;
        font-weight: 600;
        vertical-align: middle;
        white-space: nowrap;
        padding: 12px 10px;
    }

    .table td {
        font-size: 13px;
        vertical-align: middle;
        padding: 10px;
    }

    .alamat-cell {
        min-width: 200px;
        max-width: 300px;
        white-space: normal;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .pagination {
        margin-bottom: 0;
    }

</style>
@stop

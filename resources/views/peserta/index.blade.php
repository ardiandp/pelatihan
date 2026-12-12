
@extends('layouts.admin')

@section('title', 'Data Peserta')
@section('heading', 'Data Peserta')
@section('breadcrumb', 'Data Peserta')

@section('content')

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

            <div class="d-flex align-items-center gap-2">

                <span class="badge text-bg-primary px-3 py-2">
                    Total: {{ $peserta->total() }} Peserta
                </span>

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
                                    {{ $item->nama }}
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
                                {{ $item->nomor_hp ?: '-' }}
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

                                @if ($item->ijazah)

                                    <a href="{{ asset('storage/' . $item->ijazah) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-outline-primary btn-sm">

                                        <i class="bi bi-file-earmark-pdf me-1"></i>
                                        Lihat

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

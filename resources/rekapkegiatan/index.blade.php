
@extends('layouts.admin')

@section('title', 'Rekap Kegiatan')
@section('heading', 'Rekap Kegiatan')
@section('breadcrumb', 'Rekap Kegiatan')

@section('content')

{{-- Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Rekap Kegiatan Pelatihan</h3>

        <a href="{{ route('rekap-kegiatan.create') }}"
           class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Rekap Kegiatan
        </a>
    </div>

    <div class="card-body">

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('rekap-kegiatan.index') }}"
              method="GET"
              class="mb-3">

            <div class="row g-2">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari program, PIC, instruktur, NIK..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <select name="status_pengajuan" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Draft"
                            @selected(request('status_pengajuan') == 'Draft')>
                            Draft
                        </option>
                        <option value="Diajukan"
                            @selected(request('status_pengajuan') == 'Diajukan')>
                            Diajukan
                        </option>
                        <option value="Diverifikasi"
                            @selected(request('status_pengajuan') == 'Diverifikasi')>
                            Diverifikasi
                        </option>
                        <option value="Disetujui"
                            @selected(request('status_pengajuan') == 'Disetujui')>
                            Disetujui
                        </option>
                        <option value="Ditolak"
                            @selected(request('status_pengajuan') == 'Ditolak')>
                            Ditolak
                        </option>
                        <option value="Dibayarkan"
                            @selected(request('status_pengajuan') == 'Dibayarkan')>
                            Dibayarkan
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="date"
                           name="tanggal_mulai"
                           class="form-control"
                           title="Tanggal mulai dari"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-2">
                    <input type="date"
                           name="tanggal_selesai"
                           class="form-control"
                           title="Tanggal selesai sampai"
                           value="{{ request('tanggal_selesai') }}">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('rekap-kegiatan.index') }}"
                       class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>

        {{-- Informasi Jumlah Data --}}
        <div class="mb-3 text-muted">
            Menampilkan {{ $rekapKegiatan->firstItem() ?? 0 }}
            sampai {{ $rekapKegiatan->lastItem() ?? 0 }}
            dari {{ $rekapKegiatan->total() }} kegiatan
        </div>

        {{-- Tabel Rekap Kegiatan --}}
        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Program Pelatihan</th>
                        <th>PIC BPKK/BBPKK</th>
                        <th>Lokasi</th>
                        <th>Asal Organisasi</th>
                        <th>Nama Instruktur</th>
                        <th>JP</th>
                        <th>Periode Pelatihan</th>
                        <th>Jumlah Instruktur</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>PPh 21</th>
                        <th>Jumlah Diterima</th>
                        <th>Status Pengajuan</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($rekapKegiatan as $item)

                        @php
                            $statusClass = match ($item->status_pengajuan) {
                                'Draft' => 'bg-secondary',
                                'Diajukan' => 'bg-info',
                                'Diverifikasi' => 'bg-warning text-dark',
                                'Disetujui' => 'bg-success',
                                'Ditolak' => 'bg-danger',
                                'Dibayarkan' => 'bg-primary',
                                default => 'bg-secondary',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $rekapKegiatan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $item->program_pelatihan }}</strong>
                            </td>

                            <td>{{ $item->pic_bpkk_bbpk }}</td>

                            <td>{{ $item->lokasi }}</td>

                            <td>{{ $item->asal_organisasi }}</td>

                            <td>{{ $item->nama_instruktur }}</td>

                            <td class="text-center">
                                {{ $item->jp }}
                            </td>

                            <td>
                                {{ $item->tanggal_mulai_pelatihan?->format('d-m-Y') ?? '-' }}
                                <br>
                                <small class="text-muted">
                                    s.d.
                                    {{ $item->tanggal_selesai_pelatihan?->format('d-m-Y') ?? '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                {{ $item->jumlah_instruktur }}
                            </td>

                            <td class="text-end text-nowrap">
                                Rp {{ number_format((float) $item->harga_sat, 0, ',', '.') }}
                            </td>

                            <td class="text-end text-nowrap">
                                Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="text-end text-nowrap">
                                Rp {{ number_format((float) $item->pph_21, 0, ',', '.') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <strong>
                                    Rp {{ number_format((float) $item->jumlah_diterima, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="badge {{ $statusClass }}">
                                    {{ $item->status_pengajuan }}
                                </span>
                            </td>

                            <td>
                                <div class="btn-group btn-group-sm">

                                    <a href="{{ route('rekap-kegiatan.show', $item->id) }}"
                                       class="btn btn-info"
                                       title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('rekap-kegiatan.edit', $item->id) }}"
                                       class="btn btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('rekap-kegiatan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rekap kegiatan ini?')">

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
                            <td colspan="15"
                                class="text-center text-muted py-4">
                                Belum ada data rekap kegiatan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $rekapKegiatan->links() }}
        </div>

    </div>
</div>

@endsection

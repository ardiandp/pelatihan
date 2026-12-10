@extends('layouts.admin')

@section('title', 'Rekap Kegiatan')
@section('heading', 'Rekap Kegiatan')
@section('breadcrumb', 'Rekap Kegiatan')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h3 class="card-title mb-0">Daftar Rekap Kegiatan</h3>

        <a href="{{ route('rekap-kegiatan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Tambah Rekap
        </a>
    </div>

    <div class="card-body">
        {{-- Form Pencarian dan Filter --}}
        <form action="{{ route('rekap-kegiatan.index') }}" method="GET" class="mb-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="search" class="form-label small text-muted mb-1">Pencarian</label>
                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control form-control-sm"
                           placeholder="Program, PIC, lokasi, organisasi, instruktur, NIK..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label for="status_pengajuan" class="form-label small text-muted mb-1">Status</label>
                    <select id="status_pengajuan" name="status_pengajuan" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach (['Draft', 'Diajukan', 'Disetujui', 'Ditolak', 'Selesai'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected(request('status_pengajuan') === $statusOption)>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="tanggal_mulai" class="form-label small text-muted mb-1">Tanggal Mulai</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           class="form-control form-control-sm"
                           value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-2">
                    <label for="tanggal_selesai" class="form-label small text-muted mb-1">Tanggal Selesai</label>
                    <input type="date"
                           id="tanggal_selesai"
                           name="tanggal_selesai"
                           class="form-control form-control-sm"
                           value="{{ request('tanggal_selesai') }}">
                </div>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search" aria-hidden="true"></i> Cari
                    </button>
                    <a href="{{ route('rekap-kegiatan.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Informasi Jumlah Data --}}
        <div class="mb-3 text-muted small">
            Menampilkan {{ $rekapKegiatan->firstItem() ?? 0 }}
            sampai {{ $rekapKegiatan->lastItem() ?? 0 }}
            dari {{ $rekapKegiatan->total() }} data
        </div>

        {{-- Tabel Data --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No.</th>
                        <th>Program Pelatihan</th>
                        <th>PIC BPKK/BBPK</th>
                        <th>Lokasi &amp; Organisasi</th>
                        <th>Instruktur</th>
                        <th>Periode &amp; JP</th>
                        <th>Jumlah Diterima</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rekapKegiatan as $item)
                        @php
                            $badgeClass = match ($item->status_pengajuan) {
                                'Disetujui', 'Selesai' => 'bg-success',
                                'Diajukan' => 'bg-info text-dark',
                                'Ditolak' => 'bg-danger',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <tr>
                            <td>{{ $rekapKegiatan->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $item->program_pelatihan }}</strong>
                            </td>
                            <td>{{ $item->pic_bpkk_bbpk }}</td>
                            <td>
                                <div>{{ $item->lokasi }}</div>
                                <small class="text-muted">{{ $item->asal_organisasi }}</small>
                            </td>
                            <td>
                                <div><strong>{{ $item->nama_instruktur }}</strong></div>
                                <small class="text-muted">NIK: {{ $item->nik }}</small>
                            </td>
                            <td class="text-nowrap">
                                <div>
                                    {{ $item->tanggal_mulai_pelatihan?->format('d/m/Y') ?? '-' }}
                                    -
                                    {{ $item->tanggal_selesai_pelatihan?->format('d/m/Y') ?? '-' }}
                                </div>
                                <small class="text-muted">{{ $item->jp }} JP ({{ $item->jumlah_instruktur }} instruktur)</small>
                            </td>
                            <td class="text-nowrap">
                                <strong>Rp {{ number_format((float) $item->jumlah_diterima, 0, ',', '.') }}</strong>
                                <br>
                                <small class="text-muted">
                                    Bruto: Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $item->status_pengajuan }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('rekap-kegiatan.show', $item) }}"
                                       class="btn btn-info"
                                       title="Detail"
                                       aria-label="Detail {{ $item->program_pelatihan }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('rekap-kegiatan.edit', $item) }}"
                                       class="btn btn-warning"
                                       title="Edit"
                                       aria-label="Edit {{ $item->program_pelatihan }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('rekap-kegiatan.destroy', $item) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus rekap kegiatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger"
                                                title="Hapus"
                                                aria-label="Hapus {{ $item->program_pelatihan }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada data rekap kegiatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rekapKegiatan->hasPages())
            <div class="mt-3">
                {{ $rekapKegiatan->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

@endsection

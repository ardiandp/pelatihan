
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
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Instruktur dan PIC</h3>

        <a href="{{ route('data-instruktur.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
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
            <table class="table table-bordered table-striped table-hover align-middle">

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
                                    {{ $item->upload_ktp ? 'Ada' : 'Belum' }}
                                    <br>

                                    NPWP:
                                    {{ $item->upload_npwp ? 'Ada' : 'Belum' }}
                                    <br>

                                    Buku Tabungan:
                                    {{ $item->upload_buku_tabungan ? 'Ada' : 'Belum' }}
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

@endsection

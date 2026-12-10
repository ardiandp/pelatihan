 @extends('layouts.admin')

@section('title', 'Jadwal Pelatihan')
@section('heading', 'Jadwal Pelatihan')
@section('breadcrumb', 'Jadwal')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Daftar Jadwal Pelatihan</h3>

        <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>

    <div class="card-body">

        {{-- Informasi jumlah data --}}
        <div class="mb-3 text-muted">
            Menampilkan {{ $jadwal->firstItem() ?? 0 }}
            sampai {{ $jadwal->lastItem() ?? 0 }}
            dari {{ $jadwal->total() }} jadwal
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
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

@endsection
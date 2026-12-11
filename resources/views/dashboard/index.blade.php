@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

{{-- Style untuk diagram batang (tanpa library eksternal) --}}
<style>
    .dashboard-bar-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.5rem;
    }

    .dashboard-bar-label {
        width: 6rem;
        flex-shrink: 0;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .dashboard-bar-track {
        flex: 1 1 auto;
        min-height: 1.5rem;
        background: var(--bs-tertiary-bg, #e9ecef);
        border-radius: 0.25rem;
        overflow: hidden;
    }

    .dashboard-bar-fill {
        height: 100%;
        background: var(--bs-primary);
        border-radius: 0.25rem;
    }

    .dashboard-bar-value {
        width: 2rem;
        flex-shrink: 0;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
</style>

{{-- Ucapan selamat datang untuk pengguna yang login --}}
<div class="alert alert-success" role="alert">
    <i class="bi bi-person-heart me-2"></i>
    <div>Selamat datang, {{ auth()->user()->name }}!</div>
</div>

<div class="mb-3">
    <a href="{{ route('calon-peserta-pelatihan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-person-vcard"></i> Calon Peserta Pelatihan
    </a>
</div>

{{-- Form Pencarian --}}
<form action="{{ route('dashboard.index') }}" method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-md-8">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari data instruktur/PIC, PIC, atau instruktur..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="bi bi-search"></i> Cari
            </button>

            <a href="{{ route('dashboard.index') }}"
               class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
        </div>
    </div>
</form>

{{-- Ringkasan angka --}}
<div class="row g-3 mb-4">
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Peserta PIC</div>
                <div class="fs-4 fw-bold">{{ $totalPic }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Instruktur</div>
                <div class="fs-4 fw-bold">{{ $totalInstruktur }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Jadwal</div>
                <div class="fs-4 fw-bold">{{ $totalJadwal }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted">Jumlah Peserta</div>
                <div class="fs-4 fw-bold">{{ $totalPeserta }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Informasi Peserta PIC --}}
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Informasi Peserta PIC</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="pic-participants-table" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>NIK</th>
                        <th>Periode Pelatihan</th>
                        <th>Nama Bank</th>
                        <th>No. Rekening</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($picParticipants as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->nama_lengkap }}</strong>
                            </td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->nik }}</td>
                            <td>
                                {{ $item->tanggal_mulai_pelatihan?->format('d-m-Y') ?? '-' }}
                                <br>
                                <small class="text-muted">
                                    s.d.
                                    {{ $item->tanggal_selesai_pelatihan?->format('d-m-Y') ?? '-' }}
                                </small>
                            </td>
                            <td>{{ $item->nama_bank ?? '-' }}</td>
                            <td>{{ $item->no_rekening ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data peserta PIC.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Jadwal Pelatihan --}}
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">Jadwal Pelatihan</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="jadwal-table" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Kelas</th>
                        <th>Peserta</th>
                        <th>PIC</th>
                        <th>Instruktur</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td>{{ $item->tanggal?->format('d-m-Y') ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->kode_kelas }}
                                </span>
                            </td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada jadwal pelatihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Diagram batang: jumlah jadwal per tanggal --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Diagram Batang: Jumlah Jadwal per Tanggal</h3>
    </div>
    <div class="card-body">
        @if (count($barChart) > 0)
            <div class="dashboard-bar-chart">
                @foreach ($barChart as $bar)
                    <div class="dashboard-bar-row">
                        <span class="dashboard-bar-label">{{ $bar['label'] }}</span>
                        <div class="dashboard-bar-track">
                            <div class="dashboard-bar-fill" style="width: {{ $bar['percent'] }}%;"></div>
                        </div>
                        <span class="dashboard-bar-value">{{ $bar['value'] }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-muted">Belum ada jadwal pelatihan.</div>
        @endif
    </div>
</div>

<script>
    new Tabulator('#pic-participants-table', {});
    new Tabulator('#jadwal-table', {});
</script>

@endsection

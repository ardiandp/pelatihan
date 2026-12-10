@extends('layouts.admin')

@section('title', 'Detail Rekap Kegiatan')
@section('heading', 'Detail Rekap Kegiatan')
@section('breadcrumb', 'Rekap Kegiatan / Detail')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Detail Rekap Kegiatan</h3>
        <div class="d-flex gap-2">
            <a href="{{ route('rekap-kegiatan.edit', $rekapKegiatan) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit
            </a>
            <a href="{{ route('rekap-kegiatan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card-body">
        <h5 class="text-primary mb-3">
            <i class="bi bi-clipboard-data me-1" aria-hidden="true"></i>Informasi Kegiatan
        </h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th width="250">Program Pelatihan</th>
                    <td>{{ $rekapKegiatan->program_pelatihan }}</td>
                </tr>
                <tr>
                    <th>PIC BPKK/BBPK</th>
                    <td>{{ $rekapKegiatan->pic_bpkk_bbpk }}</td>
                </tr>
                <tr>
                    <th>Lokasi</th>
                    <td>{{ $rekapKegiatan->lokasi }}</td>
                </tr>
                <tr>
                    <th>Asal Organisasi</th>
                    <td>{{ $rekapKegiatan->asal_organisasi }}</td>
                </tr>
                <tr>
                    <th>Status Pengajuan</th>
                    <td><span class="badge bg-secondary">{{ $rekapKegiatan->status_pengajuan }}</span></td>
                </tr>
            </table>
        </div>

        <hr>

        <h5 class="text-primary mb-3">
            <i class="bi bi-person-badge me-1" aria-hidden="true"></i>Informasi Instruktur &amp; Periode
        </h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th width="250">Nama Instruktur</th>
                    <td>{{ $rekapKegiatan->nama_instruktur }}</td>
                </tr>
                <tr>
                    <th>NIK</th>
                    <td>{{ $rekapKegiatan->nik }}</td>
                </tr>
                <tr>
                    <th>NPWP</th>
                    <td>{{ $rekapKegiatan->npwp ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Bank / Nomor Rekening</th>
                    <td>{{ $rekapKegiatan->bank ?? '-' }} / {{ $rekapKegiatan->nomor_rekening ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Jumlah JP</th>
                    <td>{{ $rekapKegiatan->jp }} JP</td>
                </tr>
                <tr>
                    <th>Periode Pelatihan</th>
                    <td>
                        {{ $rekapKegiatan->tanggal_mulai_pelatihan?->format('d/m/Y') ?? '-' }}
                        s/d
                        {{ $rekapKegiatan->tanggal_selesai_pelatihan?->format('d/m/Y') ?? '-' }}
                    </td>
                </tr>
            </table>
        </div>

        <hr>

        <h5 class="text-primary mb-3">
            <i class="bi bi-cash-stack me-1" aria-hidden="true"></i>Perhitungan Honorarium
        </h5>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <tr>
                    <th width="250">Jumlah Instruktur</th>
                    <td>{{ $rekapKegiatan->jumlah_instruktur }}</td>
                </tr>
                <tr>
                    <th>Harga Satuan</th>
                    <td>Rp {{ number_format((float) $rekapKegiatan->harga_sat, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>Rp {{ number_format((float) $rekapKegiatan->jumlah, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>PPh 21</th>
                    <td>Rp {{ number_format((float) $rekapKegiatan->pph_21, 2, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Jumlah Diterima</th>
                    <td><strong>Rp {{ number_format((float) $rekapKegiatan->jumlah_diterima, 2, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection

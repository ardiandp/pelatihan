
@extends('layouts.admin')

@section('title', 'Detail Instruktur/PIC')
@section('heading', 'Detail Instruktur/PIC')
@section('breadcrumb', 'Data Instruktur / Detail')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Detail Data Instruktur/PIC</h3>

        <div>
            <a href="{{ route('data-instruktur.edit', $dataInstruktur->id) }}"
               class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>

            <a href="{{ route('data-instruktur.index') }}"
               class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- 1. Informasi Identitas --}}
        <h5 class="text-primary mb-3">
            <i class="bi bi-person-vcard"></i>
            Informasi Identitas
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th width="250">Nama Lengkap</th>
                    <td>{{ $dataInstruktur->nama_lengkap }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $dataInstruktur->email }}</td>
                </tr>

                <tr>
                    <th>NIK</th>
                    <td>{{ $dataInstruktur->nik }}</td>
                </tr>

                <tr>
                    <th>Peran</th>
                    <td>
                        @if ($dataInstruktur->peran == 'Instruktur')
                            <span class="badge bg-primary">Instruktur</span>
                        @else
                            <span class="badge bg-success">PIC</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <hr>

        {{-- 2. Informasi Rekening --}}
        <h5 class="text-primary mb-3">
            <i class="bi bi-bank"></i>
            Informasi Rekening
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th width="250">Nama Bank</th>
                    <td>{{ $dataInstruktur->nama_bank ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Nomor Rekening</th>
                    <td>{{ $dataInstruktur->no_rekening ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <hr>

        {{-- 3. Periode Pelatihan --}}
        <h5 class="text-primary mb-3">
            <i class="bi bi-calendar-event"></i>
            Periode Pelatihan
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th width="250">Tanggal Mulai</th>
                    <td>
                        {{ $dataInstruktur->tanggal_mulai_pelatihan?->format('d-m-Y') ?? '-' }}
                    </td>
                </tr>

                <tr>
                    <th>Tanggal Selesai</th>
                    <td>
                        {{ $dataInstruktur->tanggal_selesai_pelatihan?->format('d-m-Y') ?? '-' }}
                    </td>
                </tr>
            </table>
        </div>

        <hr>

        {{-- 4. Dokumen Pendukung --}}
        <h5 class="text-primary mb-3">
            <i class="bi bi-file-earmark-lock"></i>
            Dokumen Pendukung
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered">

                <thead class="table-light">
                    <tr>
                        <th>Nama Dokumen</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>KTP</td>
                        <td>
                            @if ($dataInstruktur->upload_ktp)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Belum Diunggah</span>
                            @endif
                        </td>
                        <td>
                            @if ($dataInstruktur->upload_ktp)
                                <a href="{{ route('data-instruktur.document', [
                                    'dataInstruktur' => $dataInstruktur->id,
                                    'field' => 'upload_ktp'
                                ]) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td>NPWP</td>
                        <td>
                            @if ($dataInstruktur->upload_npwp)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Belum Diunggah</span>
                            @endif
                        </td>
                        <td>
                            @if ($dataInstruktur->upload_npwp)
                                <a href="{{ route('data-instruktur.document', [
                                    'dataInstruktur' => $dataInstruktur->id,
                                    'field' => 'upload_npwp'
                                ]) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td>Buku Tabungan</td>
                        <td>
                            @if ($dataInstruktur->upload_buku_tabungan)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Belum Diunggah</span>
                            @endif
                        </td>
                        <td>
                            @if ($dataInstruktur->upload_buku_tabungan)
                                <a href="{{ route('data-instruktur.document', [
                                    'dataInstruktur' => $dataInstruktur->id,
                                    'field' => 'upload_buku_tabungan'
                                ]) }}"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-download"></i> Download
                                </a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <hr>

        {{-- Informasi Sistem --}}
        <h5 class="text-primary mb-3">
            <i class="bi bi-clock-history"></i>
            Informasi Sistem
        </h5>

        <table class="table table-bordered">
            <tr>
                <th width="250">Tanggal Dibuat</th>
                <td>
                    {{ $dataInstruktur->created_at?->format('d-m-Y H:i') ?? '-' }}
                </td>
            </tr>

            <tr>
                <th>Terakhir Diperbarui</th>
                <td>
                    {{ $dataInstruktur->updated_at?->format('d-m-Y H:i') ?? '-' }}
                </td>
            </tr>
        </table>

    </div>
</div>

@endsection

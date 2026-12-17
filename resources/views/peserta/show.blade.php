
@extends('layouts.admin')

@section('title', 'Detail Peserta')
@section('heading', 'Detail Peserta')
@section('breadcrumb', 'Peserta / Detail')

@section('content')

<div class="container-fluid">

    {{-- INFORMASI UTAMA --}}
    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-person-vcard me-2"></i>
                Informasi Peserta
            </h3>

            <div class="card-tools">
                <a href="{{ route('peserta.edit', $peserta->id) }}"
                   class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>
                    Edit Data
                </a>
            </div>
        </div>

        <div class="card-body">

            {{-- STATUS VERIFIKASI --}}
            <div class="mb-4">
                <span class="text-muted me-2">Status Verifikasi:</span>

                @if ($peserta->verifikasi == 'Diterima')
                    <span class="badge text-bg-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Diterima
                    </span>
                @elseif ($peserta->verifikasi == 'Ditolak')
                    <span class="badge text-bg-danger">
                        <i class="bi bi-x-circle me-1"></i>
                        Ditolak
                    </span>
                @else
                    <span class="badge text-bg-warning">
                        <i class="bi bi-clock me-1"></i>
                        Pending
                    </span>
                @endif
            </div>

            {{-- IDENTITAS --}}
            <h5 class="section-title">
                <i class="bi bi-person me-2"></i>
                Identitas Peserta
            </h5>

            <div class="row detail-section">
                <div class="col-md-6 detail-item">
                    <label>Nama Lengkap</label>
                    <div>{{ $peserta->nama }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>NIK</label>
                    <div>{{ $peserta->nik }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>No. HP / WhatsApp</label>
                    <div>{{ $peserta->no_hp_wa }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Email</label>
                    <div>{{ $peserta->email ?: '-' }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Tempat Lahir</label>
                    <div>{{ $peserta->tempat_lahir ?: '-' }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Tanggal Lahir</label>
                    <div>
                        {{ $peserta->tanggal_lahir
                            ? $peserta->tanggal_lahir->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-12 detail-item">
                    <label>Alamat</label>
                    <div>{{ $peserta->alamat ?: '-' }}</div>
                </div>
            </div>

            <hr>

            {{-- PENDIDIKAN --}}
            <h5 class="section-title">
                <i class="bi bi-mortarboard me-2"></i>
                Informasi Pendidikan
            </h5>

            <div class="row detail-section">
                <div class="col-md-6 detail-item">
                    <label>Pendidikan Terakhir</label>
                    <div>{{ $peserta->pendidikan_terakhir ?: '-' }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Nomor Ijazah</label>
                    <div>{{ $peserta->no_ijasah ?: '-' }}</div>
                </div>
            </div>

            <hr>

            {{-- DOKUMEN --}}
            <h5 class="section-title">
                <i class="bi bi-file-earmark-text me-2"></i>
                Dokumen Peserta
            </h5>

            <div class="row detail-section">

                @php
                    $dokumen = [
                        'foto_ktp' => 'Foto KTP',
                        'scan_siap_kerja' => 'Scan Kartu Siap Kerja',
                        'scan_ijazah_sma' => 'Scan Ijazah SMA',
                    ];
                @endphp

                @foreach ($dokumen as $field => $label)
                    <div class="col-md-4 mb-3">
                        <div class="document-card">
                            <div class="fw-semibold mb-2">
                                <i class="bi bi-file-earmark me-1"></i>
                                {{ $label }}
                            </div>

                            @if ($peserta->$field)
                                <span class="badge text-bg-success mb-2">
                                    Sudah Diunggah
                                </span>

                                <div>
                                    <a href="{{ route('peserta.dokumen', [
                                            'peserta' => $peserta->id,
                                            'field' => $field
                                        ]) }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye me-1"></i>
                                        Lihat Dokumen
                                    </a>
                                </div>
                            @else
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>

            <hr>

            {{-- KESEDIAAN --}}
            <h5 class="section-title">
                <i class="bi bi-clipboard-check me-2"></i>
                Kesediaan dan Keikutsertaan
            </h5>

            <div class="row detail-section">

                <div class="col-md-6 detail-item">
                    <label>Bersedia Mengikuti Pelatihan</label>
                    <div>
                        @if ($peserta->bersedia_ikut_pelatihan)
                            <span class="badge text-bg-success">Ya, Bersedia</span>
                        @else
                            <span class="badge text-bg-danger">Tidak Bersedia</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Bergabung Grup WhatsApp</label>
                    <div>
                        @if ($peserta->join_group_wa)
                            <span class="badge text-bg-success">Sudah Bergabung</span>
                        @else
                            <span class="badge text-bg-secondary">Belum Bergabung</span>
                        @endif
                    </div>
                </div>

            </div>

            <hr>

            {{-- INFORMASI SISTEM --}}
            <h5 class="section-title">
                <i class="bi bi-clock-history me-2"></i>
                Informasi Data
            </h5>

            <div class="row detail-section">
                <div class="col-md-6 detail-item">
                    <label>Tanggal Registrasi</label>
                    <div>{{ $peserta->created_at?->format('d-m-Y H:i') ?? '-' }}</div>
                </div>

                <div class="col-md-6 detail-item">
                    <label>Terakhir Diperbarui</label>
                    <div>{{ $peserta->updated_at?->format('d-m-Y H:i') ?? '-' }}</div>
                </div>
            </div>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('peserta.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('peserta.edit', $peserta->id) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Peserta
            </a>
        </div>

    </div>

</div>

@stop

@section('css')
<style>
    .section-title {
        font-size: 1.05rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #343a40;
    }

    .detail-section {
        row-gap: 1rem;
    }

    .detail-item label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 4px;
    }

    .detail-item div {
        color: #212529;
    }

    .document-card {
        height: 100%;
        padding: 15px;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background: #fff;
    }
</style>
@stop

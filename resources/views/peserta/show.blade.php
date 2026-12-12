
@extends('layouts.admin')

@section('title', 'Detail Peserta')
@section('heading', 'Detail Peserta')
@section('breadcrumb', 'Detail Peserta')

@section('content')

@php
    $status = trim((string) ($peserta->verifikasi ?? 'Pending'));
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

<div class="row">

    {{-- Informasi Peserta --}}
    <div class="col-lg-8">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title fw-semibold">
                    <i class="bi bi-person-vcard me-2"></i>
                    Informasi Identitas Peserta
                </h3>
            </div>

            <div class="card-body">

                <div class="row mb-3">

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Nama Lengkap</label>
                        <div class="detail-value">
                            {{ $peserta->nama ?: '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">NIK</label>
                        <div class="detail-value">
                            {{ $peserta->nik ?: '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Tempat Lahir</label>
                        <div class="detail-value">
                            {{ $peserta->tempat_lahir ?: '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Tanggal Lahir</label>
                        <div class="detail-value">
                            {{ $peserta->tanggal_lahir ?: '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Pendidikan Terakhir</label>
                        <div class="detail-value">
                            {{ $peserta->pendidikan_terakhir ?: '-' }}
                        </div>
                    </div>

                </div>

                <hr>

                <h6 class="fw-semibold mb-3">
                    <i class="bi bi-telephone me-2"></i>
                    Informasi Kontak
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Nomor HP</label>
                        <div class="detail-value">
                            {{ $peserta->nomor_hp ?: '-' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="detail-label">Email</label>
                        <div class="detail-value">
                            {{ $peserta->email ?: '-' }}
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="detail-label">Alamat Lengkap</label>
                        <div class="detail-value">
                            {{ $peserta->alamat ?: '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- Dokumen --}}
        <div class="card">

            <div class="card-header">
                <h3 class="card-title fw-semibold">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Dokumen Persyaratan
                </h3>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <div class="fw-semibold">
                            Ijazah
                        </div>

                        <small class="text-muted">
                            Dokumen pendidikan peserta
                        </small>
                    </div>

                    <div>
                        @if ($peserta->ijazah)

                            <a href="{{ asset('storage/' . $peserta->ijazah) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-primary btn-sm">

                                <i class="bi bi-eye me-1"></i>
                                Lihat Dokumen

                            </a>

                        @else

                            <span class="badge text-bg-secondary">
                                Belum diunggah
                            </span>

                        @endif
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Status Peserta --}}
    <div class="col-lg-4">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title fw-semibold">
                    <i class="bi bi-shield-check me-2"></i>
                    Status Verifikasi
                </h3>
            </div>

            <div class="card-body text-center py-4">

                <div class="mb-3">
                    @if ($badgeClass === 'success')
                        <i class="bi bi-check-circle-fill text-success"
                           style="font-size: 55px;"></i>
                    @elseif ($badgeClass === 'danger')
                        <i class="bi bi-x-circle-fill text-danger"
                           style="font-size: 55px;"></i>
                    @else
                        <i class="bi bi-clock-history text-warning"
                           style="font-size: 55px;"></i>
                    @endif
                </div>

                <h5 class="fw-semibold mb-3">
                    Status Peserta
                </h5>

                <span class="badge text-bg-{{ $badgeClass }} fs-6 px-4 py-2">
                    {{ $statusLabel }}
                </span>

                <hr>

                <div class="text-start">

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">ID Peserta</span>
                        <strong>{{ $peserta->id }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Dibuat</span>
                        <strong>
                            {{ $peserta->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Diperbarui</span>
                        <strong>
                            {{ $peserta->updated_at?->format('d-m-Y H:i') ?? '-' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        {{-- Informasi --}}
        <div class="card">

            <div class="card-body">

                <h6 class="fw-semibold">
                    <i class="bi bi-info-circle me-2 text-primary"></i>
                    Informasi
                </h6>

                <p class="text-muted small mb-0">
                    Halaman ini menampilkan informasi lengkap calon
                    peserta pelatihan yang tersimpan di dalam sistem.
                </p>

            </div>

        </div>

    </div>

</div>

{{-- Tombol Navigasi --}}
<div class="d-flex justify-content-between mt-3">

    <a href="{{ route('peserta.index') }}"
       class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>

    <a href="{{ route('peserta.edit', $peserta->id) }}"
       class="btn btn-warning">
        <i class="bi bi-pencil-square me-1"></i>
        Edit Peserta
    </a>

</div>

@stop

@section('css')
<style>

    .detail-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--bs-secondary-color);
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 500;
        overflow-wrap: anywhere;
        line-height: 1.6;
    }

</style>
@stop

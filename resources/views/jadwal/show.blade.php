 @extends('layouts.admin')

@section('title', 'Detail Jadwal')
@section('heading', 'Detail Jadwal Pelatihan')
@section('breadcrumb', 'Detail Jadwal')

@section('content')

{{-- HEADER DETAIL --}}
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h4 class="mb-1">
                    <i class="bi bi-calendar-event text-primary"></i>
                    {{ $jadwal->kode_kelas }}
                </h4>
                <div class="text-muted">
                    Detail informasi jadwal pelatihan
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                <a href="{{ route('jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Jadwal
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">

    {{-- INFORMASI JADWAL --}}
    <div class="col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-calendar3 me-1"></i>
                    Informasi Jadwal
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="40%">Kode Kelas</th>
                        <td>: <strong>{{ $jadwal->kode_kelas }}</strong></td>
                    </tr>
                    <tr>
                        <th>Kode Voucher</th>
                        <td>: {{ $jadwal->kode_voucher ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pelatihan</th>
                        <td>:
                            {{ $jadwal->tanggal?->translatedFormat('l, d F Y') ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <th>Jumlah Peserta</th>
                        <td>: {{ $jadwal->peserta ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>: {{ $jadwal->created_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diperbarui</th>
                        <td>: {{ $jadwal->updated_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- INFORMASI ORGANISASI --}}
    <div class="col-lg-6">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-building me-1"></i>
                    Informasi Organisasi
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="40%">Asal Organisasi</th>
                        <td>: {{ $jadwal->asal_organisasi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $jadwal->alamat ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- INFORMASI PIC --}}
    <div class="col-lg-6">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-person-badge me-1"></i>
                    Informasi PIC / Penanggung Jawab
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="40%">Nama PIC</th>
                        <td>: {{ $jadwal->pic ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>: {{ $jadwal->no_telpon_pic ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>: {{ $jadwal->bank_pic ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Rekening</th>
                        <td>: {{ $jadwal->rekening_pic ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- INFORMASI REKENING PESERTA --}}
    <div class="col-lg-6">
        <div class="card card-info card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-bank me-1"></i>
                    Informasi Rekening Peserta
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th width="40%">Nama Bank</th>
                        <td>: {{ $jadwal->bank_siswa ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Rekening</th>
                        <td>: {{ $jadwal->nomor_rekening_siswa ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- INFORMASI INSTRUKTUR --}}
    <div class="col-lg-12">
        <div class="card card-success card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="bi bi-person-video3 me-1"></i>
                    Informasi Instruktur
                </h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="40%">Nama Instruktur</th>
                                <td>: {{ $jadwal->instruktur ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon</th>
                                <td>: {{ $jadwal->no_telpon_instruktur ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <th width="40%">Nama Bank</th>
                                <td>: {{ $jadwal->bank_instruktur ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Rekening</th>
                                <td>: {{ $jadwal->rekening_instruktur ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
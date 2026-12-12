
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Instruktur - Portal Pelatihan</title>

    {{-- AdminLTE 4 --}}
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/bootstrap-icons/font/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --page-bg: #f4f6f9;
            --card-bg: #ffffff;
            --text-color: #343a40;
            --muted-color: #6c757d;
            --border-color: #dee2e6;
            --primary-color: #0d6efd;
        }

        body.dark-mode {
            --page-bg: #171923;
            --card-bg: #242936;
            --text-color: #e2e8f0;
            --muted-color: #a0aec0;
            --border-color: #3b4252;
        }

        body {
            background: var(--page-bg);
            color: var(--text-color);
            min-height: 100vh;
        }

        .navbar-custom {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: var(--text-color);
        }

        .form-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, .04);
        }

        .form-control,
        .form-select {
            background-color: var(--card-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: var(--card-bg);
            color: var(--text-color);
        }

        .form-control::placeholder {
            color: var(--muted-color);
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .form-label {
            font-weight: 600;
            font-size: .9rem;
        }

        .required {
            color: #dc3545;
        }

        .text-muted-custom {
            color: var(--muted-color);
        }

        .upload-info {
            font-size: .8rem;
            color: var(--muted-color);
            margin-top: 5px;
        }

        .footer-custom {
            color: var(--muted-color);
        }
    </style>
</head>

<body>

{{-- ===================================================== --}}
{{-- NAVBAR --}}
{{-- ===================================================== --}}

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">

        <a href="{{ route('home') }}" class="navbar-brand fw-bold">
            <i class="bi bi-mortarboard-fill text-primary me-2"></i>
            Portal Pelatihan
        </a>

        <button type="button"
                class="btn btn-outline-secondary btn-sm"
                id="themeToggle">

            <i class="bi bi-moon-stars" id="themeIcon"></i>
            <span id="themeText">Mode Gelap</span>

        </button>

    </div>
</nav>


{{-- ===================================================== --}}
{{-- MAIN CONTENT --}}
{{-- ===================================================== --}}

<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-9">

            {{-- TOMBOL KEMBALI --}}

            <div class="mb-4">

                <a href="{{ route('home') }}"
                   class="text-decoration-none text-muted-custom">

                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke halaman utama

                </a>

            </div>


            {{-- HEADER FORM --}}

            <div class="mb-4">

                <h3 class="fw-bold mb-2">
                    Formulir Pendaftaran Instruktur
                </h3>

                <p class="text-muted-custom mb-0">
                    Silakan lengkapi formulir pendaftaran instruktur
                    dengan data identitas, informasi rekening,
                    periode pelatihan, dan dokumen administrasi.
                </p>

            </div>


            {{-- NOTIFIKASI SUCCESS --}}

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            {{-- NOTIFIKASI ERROR --}}

            @if($errors->any())

                <div class="alert alert-danger">

                    <strong>Periksa kembali data pendaftaran:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ===================================================== --}}
            {{-- FORM CARD --}}
            {{-- ===================================================== --}}

            <div class="form-card p-4 p-md-5">

                <form action="{{ route('home-store-instruktur') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf


                    {{-- ================================================= --}}
                    {{-- 1. IDENTITAS INSTRUKTUR --}}
                    {{-- ================================================= --}}

                    <div class="section-title">

                        <i class="bi bi-person-vcard me-2 text-primary"></i>

                        Identitas Instruktur

                    </div>


                    <div class="row">

                        {{-- Nama Lengkap --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="nama_lengkap"
                                   class="form-control @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap') }}"
                                   placeholder="Masukkan nama lengkap"
                                   maxlength="150"
                                   required>

                            @error('nama_lengkap')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- NIK --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                NIK <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="nik"
                                   class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik') }}"
                                   placeholder="16 digit NIK"
                                   maxlength="16"
                                   inputmode="numeric"
                                   required>

                            @error('nik')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Email --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Email <span class="required">*</span>
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   maxlength="150"
                                   required>

                            @error('email')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- 2. INFORMASI REKENING --}}
                    {{-- ================================================= --}}

                    <div class="section-title mt-4">

                        <i class="bi bi-bank me-2 text-primary"></i>

                        Informasi Rekening

                    </div>


                    <div class="row">

                        {{-- Nama Bank --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nama Bank
                            </label>

                            <input type="text"
                                   name="nama_bank"
                                   class="form-control @error('nama_bank') is-invalid @enderror"
                                   value="{{ old('nama_bank') }}"
                                   placeholder="Contoh: BCA, BRI, Mandiri"
                                   maxlength="100">

                            @error('nama_bank')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Nomor Rekening --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Nomor Rekening
                            </label>

                            <input type="text"
                                   name="no_rekening"
                                   class="form-control @error('no_rekening') is-invalid @enderror"
                                   value="{{ old('no_rekening') }}"
                                   placeholder="Masukkan nomor rekening"
                                   maxlength="50">

                            @error('no_rekening')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- 3. PERIODE PELATIHAN --}}
                    {{-- ================================================= --}}

                    <div class="section-title mt-4">

                        <i class="bi bi-calendar-range me-2 text-primary"></i>

                        Periode Pelatihan

                    </div>


                    <div class="row">

                        {{-- Tanggal Mulai --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Mulai <span class="required">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_mulai_pelatihan"
                                   class="form-control @error('tanggal_mulai_pelatihan') is-invalid @enderror"
                                   value="{{ old('tanggal_mulai_pelatihan') }}"
                                   required>

                            @error('tanggal_mulai_pelatihan')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Tanggal Selesai --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Tanggal Selesai <span class="required">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_selesai_pelatihan"
                                   class="form-control @error('tanggal_selesai_pelatihan') is-invalid @enderror"
                                   value="{{ old('tanggal_selesai_pelatihan') }}"
                                   required>

                            @error('tanggal_selesai_pelatihan')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Peran --}}

                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Peran <span class="required">*</span>
                            </label>

                            <select name="peran"
                                    class="form-select @error('peran') is-invalid @enderror"
                                    required>

                                <option value="">-- Pilih Peran --</option>

                                <option value="Instruktur"
                                    {{ old('peran', 'Instruktur') == 'Instruktur' ? 'selected' : '' }}>
                                    Instruktur
                                </option>

                                <option value="PIC"
                                    {{ old('peran') == 'PIC' ? 'selected' : '' }}>
                                    PIC
                                </option>

                            </select>

                            @error('peran')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- 4. DOKUMEN ADMINISTRASI --}}
                    {{-- ================================================= --}}

                    <div class="section-title mt-4">

                        <i class="bi bi-file-earmark-text me-2 text-primary"></i>

                        Dokumen Administrasi

                    </div>


                    <div class="alert alert-info py-2">

                        <i class="bi bi-info-circle me-2"></i>

                        Dokumen dapat diunggah dalam format PDF, JPG, JPEG,
                        atau PNG dengan ukuran maksimal 5 MB per file.

                    </div>


                    {{-- Upload KTP --}}

                    <div class="mb-3">

                        <label class="form-label">
                            Upload KTP
                        </label>

                        <input type="file"
                               name="upload_ktp"
                               class="form-control @error('upload_ktp') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <div class="upload-info">
                            Format PDF/JPG/PNG, maksimal 5 MB.
                        </div>

                        @error('upload_ktp')

                            <div class="text-danger small">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Upload NPWP --}}

                    <div class="mb-3">

                        <label class="form-label">
                            Upload NPWP
                        </label>

                        <input type="file"
                               name="upload_npwp"
                               class="form-control @error('upload_npwp') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <div class="upload-info">
                            Format PDF/JPG/PNG, maksimal 5 MB.
                        </div>

                        @error('upload_npwp')

                            <div class="text-danger small">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- Upload Buku Tabungan --}}

                    <div class="mb-3">

                        <label class="form-label">
                            Upload Buku Tabungan
                        </label>

                        <input type="file"
                               name="upload_buku_tabungan"
                               class="form-control @error('upload_buku_tabungan') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <div class="upload-info">
                            Format PDF/JPG/PNG, maksimal 5 MB.
                        </div>

                        @error('upload_buku_tabungan')

                            <div class="text-danger small">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ================================================= --}}
                    {{-- 5. STATUS VERIFIKASI --}}
                    {{-- ================================================= --}}

                    <div class="alert alert-warning mt-4 mb-4">

                        <div class="d-flex align-items-center">

                            <i class="bi bi-hourglass-split fs-4 me-3"></i>

                            <div>

                                <strong>
                                    Status Verifikasi: Pending
                                </strong>

                                <div class="small">
                                    Data pendaftaran akan diperiksa oleh
                                    admin setelah formulir dikirim.
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- TOMBOL AKSI --}}
                    {{-- ================================================= --}}

                    <div class="d-flex flex-column flex-md-row gap-2 justify-content-end">

                        <a href="{{ route('home') }}"
                           class="btn btn-outline-secondary">

                            <i class="bi bi-x-circle me-1"></i>

                            Batal

                        </a>


                        <button type="submit"
                                class="btn btn-primary px-4">

                            <i class="bi bi-send me-1"></i>

                            Kirim Pendaftaran

                        </button>

                    </div>

                </form>

            </div>


            {{-- FOOTER --}}

            <div class="text-center mt-4 footer-custom small">

                &copy; {{ date('Y') }} Portal Pelatihan.
                Seluruh hak cipta dilindungi.

            </div>

        </div>

    </div>

</main>


{{-- ===================================================== --}}
{{-- JAVASCRIPT --}}
{{-- ===================================================== --}}

<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script>

    const body = document.body;

    const themeToggle = document.getElementById('themeToggle');

    const themeIcon = document.getElementById('themeIcon');

    const themeText = document.getElementById('themeText');


    // Mengatur tema halaman

    function applyTheme(theme) {

        if (theme === 'dark') {

            body.classList.add('dark-mode');

            themeIcon.className = 'bi bi-sun';

            themeText.textContent = 'Mode Terang';

        } else {

            body.classList.remove('dark-mode');

            themeIcon.className = 'bi bi-moon-stars';

            themeText.textContent = 'Mode Gelap';

        }

    }


    // Membaca tema yang tersimpan

    applyTheme(localStorage.getItem('portal-theme') || 'light');


    // Tombol pergantian tema

    themeToggle.addEventListener('click', function () {

        const isDark = body.classList.contains('dark-mode');

        const newTheme = isDark ? 'light' : 'dark';

        localStorage.setItem('portal-theme', newTheme);

        applyTheme(newTheme);

    });

</script>

</body>
</html>


<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Form Pendaftaran Calon Peserta</title>

    <!-- AdminLTE 4 -->
    <link rel="stylesheet"
          href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="{{ asset('adminlte/plugins/bootstrap-icons/font/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --primary: #1769aa;
            --page-bg: #f5f7fb;
            --card-bg: #ffffff;
            --text: #263445;
            --muted: #718096;
            --border: #e7edf4;
        }

        [data-bs-theme="dark"] {
            --page-bg: #111827;
            --card-bg: #1f2937;
            --text: #e5e7eb;
            --muted: #a7b2c2;
            --border: #374151;
        }

        body {
            min-height: 100vh;
            background: var(--page-bg);
            color: var(--text);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            transition: background .25s, color .25s;
        }

        .navbar-portal {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            font-size: 22px;
        }

        .brand-title {
            color: var(--text);
            font-weight: 800;
            font-size: 16px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 11px;
        }

        .theme-toggle {
            background: var(--card-bg);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 8px 12px;
        }

        .page-heading {
            background: linear-gradient(125deg, #102a43, #1769aa);
            color: #fff;
            padding: 35px;
            border-radius: 18px;
        }

        .form-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        .form-card-header {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .form-card-body {
            padding: 25px;
        }

        .form-label {
            color: var(--text);
            font-size: 13px;
            font-weight: 650;
        }

        .form-control {
            background: var(--card-bg);
            color: var(--text);
            border-color: var(--border);
            padding: 10px 12px;
        }

        .form-control:focus {
            background: var(--card-bg);
            color: var(--text);
        }

        .form-control::placeholder {
            color: var(--muted);
        }

        .required {
            color: #dc3545;
        }

        .notice {
            background: rgba(23, 105, 170, .08);
            border: 1px solid rgba(23, 105, 170, .2);
            border-radius: 12px;
            padding: 15px;
            color: var(--text);
        }

        .section-heading {
            color: var(--text);
            font-size: 15px;
            font-weight: 750;
            margin-bottom: 17px;
        }

        .section-heading i {
            color: var(--primary);
        }

        .footer-portal {
            color: var(--muted);
            border-top: 1px solid var(--border);
        }

        @media(max-width: 576px) {
            .page-heading {
                padding: 25px 20px;
            }

            .form-card-body {
                padding: 18px;
            }

            .form-card-header {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar-portal py-3">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">

                <a href="{{ route('home') }}"
                   class="d-flex align-items-center gap-3 text-decoration-none">

                    <div class="brand-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div>
                        <div class="brand-title">PORTAL PELATIHAN</div>
                        <div class="brand-subtitle">
                            Sistem Pendataan Pelatihan
                        </div>
                    </div>

                </a>

                <button type="button"
                        class="theme-toggle"
                        id="themeToggle">

                    <i class="bi bi-moon-stars-fill" id="themeIcon"></i>

                    <span class="d-none d-sm-inline ms-1" id="themeText">
                        Dark Mode
                    </span>

                </button>

            </div>
        </div>
    </nav>


    <main class="container py-4 py-lg-5">

        <!-- HEADER -->
        <section class="page-heading mb-4">

            <div class="mb-3">
                <a href="{{ route('home') }}"
                   class="text-white text-decoration-none small">

                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Halaman Utama

                </a>
            </div>

            <span class="badge bg-light text-primary mb-3">
                PENDAFTARAN PESERTA
            </span>

            <h2 class="fw-bold mb-2">
                Formulir Calon Peserta Pelatihan
            </h2>

            <p class="mb-0 text-white-50">
                Silakan lengkapi informasi diri Anda dengan benar
                untuk mengikuti kegiatan pelatihan.
            </p>

        </section>


        <!-- ALERT SUCCESS -->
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


        <!-- ALERT ERROR -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        <!-- VALIDATION ERROR -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Mohon periksa kembali data Anda.</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="form-card">

                    <div class="form-card-header">

                        <h5 class="fw-bold mb-1"
                            style="color:var(--text)">

                            <i class="bi bi-person-vcard text-primary me-2"></i>
                            Informasi Calon Peserta

                        </h5>

                        <small style="color:var(--muted)">
                            Lengkapi formulir berikut. Kolom bertanda
                            (*) wajib diisi.
                        </small>

                    </div>


                    <div class="form-card-body">

                        <!-- INFORMASI VERIFIKASI -->
                        <div class="notice mb-4">

                            <div class="d-flex gap-3">

                                <i class="bi bi-info-circle-fill text-primary fs-4"></i>

                                <div>
                                    <strong>Informasi Pendaftaran</strong>

                                    <div class="small mt-1">
                                        Data yang Anda kirim akan diperiksa
                                        oleh admin. Status pendaftaran awal
                                        adalah Pending dan akan diperbarui
                                        setelah proses verifikasi.
                                    </div>
                                </div>

                            </div>

                        </div>


                        <form action="{{ route('home-store-peserta') }}"
                              method="POST">

                            @csrf


                            <!-- IDENTITAS -->
                            <div class="section-heading">

                                <i class="bi bi-person-lines-fill me-2"></i>
                                Identitas Pribadi

                            </div>


                            <div class="row g-3">

                                <!-- NAMA -->
                                <div class="col-12">

                                    <label class="form-label">
                                        Nama Lengkap
                                        <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="nama"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           value="{{ old('nama') }}"
                                           placeholder="Masukkan nama lengkap"
                                           maxlength="255"
                                           required>

                                    @error('nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- NIK -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        NIK
                                    </label>

                                    <input type="text"
                                           name="nik"
                                           class="form-control @error('nik') is-invalid @enderror"
                                           value="{{ old('nik') }}"
                                           placeholder="Nomor Induk Kependudukan"
                                           maxlength="16"
                                           inputmode="numeric">

                                    @error('nik')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- NOMOR HP -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Nomor HP
                                    </label>

                                    <input type="text"
                                           name="nomor_hp"
                                           class="form-control @error('nomor_hp') is-invalid @enderror"
                                           value="{{ old('nomor_hp') }}"
                                           placeholder="Contoh: 081234567890"
                                           maxlength="20">

                                    @error('nomor_hp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- TEMPAT LAHIR -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Tempat Lahir
                                    </label>

                                    <input type="text"
                                           name="tempat_lahir"
                                           class="form-control"
                                           value="{{ old('tempat_lahir') }}"
                                           placeholder="Contoh: Tangerang">

                                </div>


                                <!-- TANGGAL LAHIR -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Tanggal Lahir
                                    </label>

                                    <input type="text"
                                           name="tanggal_lahir"
                                           class="form-control"
                                           value="{{ old('tanggal_lahir') }}"
                                           placeholder="Contoh: 18/02/1996"
                                           maxlength="100">

                                    <small class="form-text">
                                        Gunakan format tanggal sesuai identitas.
                                    </small>

                                </div>


                                <!-- PENDIDIKAN -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Pendidikan Terakhir
                                    </label>

                                    <input type="text"
                                           name="pendidikan_terakhir"
                                           class="form-control"
                                           value="{{ old('pendidikan_terakhir') }}"
                                           placeholder="Contoh: SMA, D3, S1">

                                </div>


                                <!-- EMAIL -->
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input type="text"
                                           name="email"
                                           class="form-control"
                                           value="{{ old('email') }}"
                                           placeholder="Alamat email"
                                           maxlength="255">

                                </div>


                                <!-- ALAMAT -->
                                <div class="col-12">

                                    <label class="form-label">
                                        Alamat Lengkap
                                    </label>

                                    <textarea name="alamat"
                                              class="form-control"
                                              rows="3"
                                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                                </div>


                                <!-- IJAZAH -->
                                <div class="col-12">

                                    <label class="form-label">
                                        Nomor Ijazah
                                    </label>

                                    <input type="text"
                                           name="ijazah"
                                           class="form-control"
                                           value="{{ old('ijazah') }}"
                                           placeholder="Masukkan nomor ijazah jika tersedia">

                                </div>

                            </div>


                            <hr class="my-4">


                            <!-- STATUS PENDAFTARAN -->
                            <div class="notice mb-4">

                                <div class="d-flex align-items-center gap-3">

                                    <i class="bi bi-hourglass-split fs-3 text-warning"></i>

                                    <div>
                                        <strong>Status Pendaftaran</strong>

                                        <div class="small mt-1">
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                            <span class="ms-1">
                                                Menunggu pemeriksaan admin.
                                            </span>
                                        </div>
                                    </div>

                                </div>

                            </div>


                            <!-- BUTTON -->
                            <div class="d-flex flex-column flex-sm-row
                                        justify-content-between gap-2">

                                <a href="{{ route('home') }}"
                                   class="btn btn-outline-secondary">

                                    <i class="bi bi-arrow-left me-1"></i>
                                    Kembali

                                </a>


                                <button type="submit"
                                        class="btn btn-primary px-4">

                                    <i class="bi bi-send me-2"></i>
                                    Kirim Pendaftaran

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </main>


    <!-- FOOTER -->
    <footer class="footer-portal py-4 mt-4">

        <div class="container text-center small">
            &copy; {{ date('Y') }} Portal Pendataan Pelatihan.
            All Rights Reserved.
        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const html = document.documentElement;
            const toggle = document.getElementById('themeToggle');
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');

            function applyTheme(theme) {

                html.setAttribute('data-bs-theme', theme);

                if (theme === 'dark') {
                    icon.className = 'bi bi-sun-fill';
                    text.textContent = 'Light Mode';
                } else {
                    icon.className = 'bi bi-moon-stars-fill';
                    text.textContent = 'Dark Mode';
                }
            }

            let savedTheme = 'light';

            try {
                savedTheme = localStorage.getItem('portal-theme') || 'light';
            } catch (e) {}

            applyTheme(savedTheme);

            toggle.addEventListener('click', function () {

                const current = html.getAttribute('data-bs-theme');
                const next = current === 'light' ? 'dark' : 'light';

                applyTheme(next);

                try {
                    localStorage.setItem('portal-theme', next);
                } catch (e) {}

            });

        });
    </script>

</body>
</html>

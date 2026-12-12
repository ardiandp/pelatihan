
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="Portal Pendataan Pelatihan untuk calon peserta, instruktur, dan PIC.">

    <title>Portal Pendataan Pelatihan</title>

    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/plugins/bootstrap-icons/font/bootstrap-icons.min.css') }}">

    <style>
        :root {
            --portal-primary: #1769aa;
            --portal-primary-dark: #10558d;
            --portal-bg: #f5f7fb;
            --portal-card: #ffffff;
            --portal-text: #263445;
            --portal-muted: #718096;
            --portal-border: #e7edf4;
        }

        [data-bs-theme="dark"] {
            --portal-bg: #111827;
            --portal-card: #1f2937;
            --portal-text: #e5e7eb;
            --portal-muted: #a7b2c2;
            --portal-border: #374151;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--portal-bg);
            color: var(--portal-text);
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            transition: background .25s ease, color .25s ease;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar-portal {
            background: var(--portal-card);
            border-bottom: 1px solid var(--portal-border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--portal-primary);
            color: #fff;
            border-radius: 12px;
            font-size: 23px;
        }

        .brand-title {
            font-weight: 800;
            font-size: 17px;
            color: var(--portal-text);
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 11px;
            color: var(--portal-muted);
            margin-top: 3px;
        }

        .theme-toggle {
            border: 1px solid var(--portal-border);
            color: var(--portal-text);
            background: var(--portal-card);
            border-radius: 10px;
            padding: 8px 13px;
            transition: .2s;
        }

        .theme-toggle:hover {
            background: var(--portal-bg);
        }

        /* HERO */

        .hero-section {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #102a43, #1769aa);
            border-radius: 22px;
            padding: 65px 55px;
            color: #fff;
            box-shadow: 0 15px 35px rgba(16, 42, 67, .12);
        }

        .hero-section::after {
            content: "";
            position: absolute;
            width: 330px;
            height: 330px;
            right: -90px;
            top: -120px;
            border: 50px solid rgba(255,255,255,.07);
            border-radius: 50%;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            right: 150px;
            bottom: -160px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .hero-label {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: clamp(30px, 4vw, 47px);
            line-height: 1.2;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .hero-description {
            font-size: 16px;
            line-height: 1.8;
            color: #dce8f5;
            max-width: 620px;
        }

        .hero-button {
            border-radius: 10px;
            padding: 12px 22px;
            font-weight: 700;
        }

        /* SECTION */

        .section-title {
            color: var(--portal-text);
            font-weight: 800;
        }

        .section-description {
            color: var(--portal-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .section-label {
            color: var(--portal-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        /* SERVICE CARD */

        .service-card {
            height: 100%;
            background: var(--portal-card);
            border: 1px solid var(--portal-border);
            border-radius: 17px;
            padding: 27px;
            transition: all .25s ease;
            display: flex;
            flex-direction: column;
        }

        .service-card:hover {
            transform: translateY(-6px);
            border-color: #8bbbe5;
            box-shadow: 0 14px 35px rgba(20, 60, 100, .10);
        }

        .service-icon {
            width: 57px;
            height: 57px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            font-size: 26px;
            margin-bottom: 22px;
        }

        .icon-blue {
            color: #1769aa;
            background: #e5f2ff;
        }

        .icon-green {
            color: #15965d;
            background: #e3f8ed;
        }

        .icon-orange {
            color: #d18a20;
            background: #fff3dc;
        }

        .service-card h4 {
            color: var(--portal-text);
            font-weight: 750;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .service-card p {
            color: var(--portal-muted);
            font-size: 14px;
            line-height: 1.7;
            flex-grow: 1;
        }

        .service-link {
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 15px;
        }

        .link-blue {
            color: #2684d9;
        }

        .link-green {
            color: #15965d;
        }

        .link-orange {
            color: #d18a20;
        }

        .service-link i {
            transition: transform .2s;
        }

        .service-link:hover i {
            transform: translateX(5px);
        }

        /* INFORMATION */

        .info-banner {
            background: var(--portal-card);
            border: 1px solid var(--portal-border);
            border-radius: 17px;
            padding: 27px;
        }

        .info-icon {
            font-size: 35px;
            color: var(--portal-primary);
        }

        .quote-section {
            padding: 30px 15px;
        }

        .quote-icon {
            font-size: 38px;
            color: var(--portal-primary);
        }

        /* FOOTER */

        .footer-portal {
            border-top: 1px solid var(--portal-border);
            color: var(--portal-muted);
            font-size: 13px;
            background: var(--portal-card);
        }

        /* RESPONSIVE */

        @media (max-width: 767px) {

            .hero-section {
                padding: 40px 25px;
                border-radius: 17px;
            }

            .hero-description {
                font-size: 14px;
            }

            .service-card {
                padding: 22px;
            }

            .brand-title {
                font-size: 14px;
            }

            .brand-subtitle {
                font-size: 10px;
            }

            .theme-toggle {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

    <!-- =====================================
         NAVBAR
    ====================================== -->

    <nav class="navbar-portal py-3">

        <div class="container">

            <div class="d-flex align-items-center justify-content-between">

                <!-- BRAND -->

                <a href="{{ route('home') }}"
                    class="d-flex align-items-center gap-3">

                    <div class="brand-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div>
                        <div class="brand-title">
                            PORTAL PELATIHAN
                        </div>

                        <div class="brand-subtitle">
                            Sistem Pendataan Pelatihan
                        </div>
                    </div>

                </a>


                <!-- NAV ACTION -->

                <div class="d-flex align-items-center gap-2">

                    <!-- THEME TOGGLE -->

                    <button type="button"
                        class="theme-toggle"
                        id="themeToggle"
                        aria-label="Ganti tema">

                        <i class="bi bi-moon-stars-fill"
                            id="themeIcon"></i>

                        <span class="d-none d-sm-inline ms-1"
                            id="themeText">
                            Dark Mode
                        </span>

                    </button>


                    <!-- LOGIN / DASHBOARD -->

                    @auth

                        <a href="{{ route('users.index') }}"
                            class="btn btn-primary btn-sm px-3">

                            <i class="bi bi-speedometer2 me-1"></i>

                            <span class="d-none d-sm-inline">
                                Dashboard Admin
                            </span>

                            <span class="d-sm-none">
                                Admin
                            </span>

                        </a>

                    @else

                        <a href="{{ route('login') }}"
                            class="btn btn-outline-primary btn-sm px-3">

                            <i class="bi bi-box-arrow-in-right me-1"></i>

                            <span class="d-none d-sm-inline">
                                Login Admin
                            </span>

                            <span class="d-sm-none">
                                Login
                            </span>

                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>


    <!-- =====================================
         MAIN CONTENT
    ====================================== -->

    <main class="container py-4 py-lg-5">


        <!-- HERO SECTION -->

        <section class="hero-section mb-5">

            <div class="hero-content">

                <span class="hero-label">

                    <i class="bi bi-stars me-2"></i>

                    PORTAL INFORMASI DAN PENDATAAN

                </span>


                <h1 class="hero-title">

                    Bangun Kompetensi,
                    <br>
                    Ciptakan Masa Depan.

                </h1>


                <p class="hero-description">

                    Selamat datang di Portal Pendataan Pelatihan.

                    Platform terintegrasi untuk mengelola informasi
                    calon peserta, instruktur, dan PIC secara mudah,
                    tertib, dan terorganisir.

                </p>


                <a href="#layanan"
                    class="btn btn-light hero-button mt-3">

                    Mulai Pendataan

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </section>


        <!-- =====================================
             SERVICE SECTION
        ====================================== -->

        <section id="layanan" class="mb-5">


            <div class="text-center mb-4">

                <span class="section-label">
                    LAYANAN PORTAL
                </span>

                <h2 class="section-title mt-2">
                    Pilih Layanan Pendataan
                </h2>

                <p class="section-description">
                    Silakan pilih layanan sesuai kebutuhan Anda.
                </p>

            </div>


            <div class="row g-4">


                <!-- CALON PESERTA -->

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon icon-blue">

                            <i class="bi bi-people-fill"></i>

                        </div>


                        <h4>
                            Calon Peserta Pelatihan
                        </h4>


                        <p>

                            Kelola data calon peserta pelatihan,
                            mulai dari identitas pribadi,
                            informasi pendidikan, hingga
                            kelengkapan administrasi.

                        </p>


                        <a href="{{ route('daftar-peserta-pelatihan') }}"
                            class="service-link link-blue">

                            Input Data Peserta

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- INSTRUKTUR -->

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon icon-green">

                            <i class="bi bi-person-video3"></i>

                        </div>


                        <h4>
                            Data Instruktur
                        </h4>


                        <p>

                            Pengelolaan profil instruktur,
                            informasi identitas, rekening bank,
                            periode pelatihan, serta dokumen
                            administrasi pendukung.

                        </p>


                        <a href="{{ route('home.daftar-instruktur', ['peran' => 'Instruktur']) }}"
                            class="service-link link-green">

                            Input Data Instruktur / PIC

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


                <!-- PIC -->

                <div class="col-md-4">

                    <div class="service-card">

                        <div class="service-icon icon-orange">

                            <i class="bi bi-person-badge-fill"></i>

                        </div>


                        <h4>
                            Data Jadwal pelatihan
                        </h4>


                        <p>

                            Pengelolaan data penanggung jawab
                            kegiatan pelatihan, informasi
                            kontak, identitas, serta
                            kelengkapan administrasi.

                        </p>


                        <a href="{{ route('list-jadwal', ['peran' => 'PIC']) }}"
                            class="service-link link-orange">

                            Lihat Data Jadwal Pelatihan

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>


            </div>

        </section>


        <!-- =====================================
             INFORMATION BANNER
        ====================================== -->

        <section class="info-banner mb-5">

            <div class="row align-items-center g-3">

                <div class="col-auto">

                    <div class="info-icon">

                        <i class="bi bi-lightbulb-fill"></i>

                    </div>

                </div>


                <div class="col">

                    <h5 class="section-title mb-2">

                        Data Terorganisir,
                        Pelatihan Lebih Berkualitas

                    </h5>


                    <p class="section-description mb-0">

                        Setiap pelatihan yang berkualitas dimulai
                        dari perencanaan dan pendataan yang baik.

                        Melalui pengelolaan data yang terstruktur,
                        kita dapat menciptakan proses pelatihan
                        yang lebih efektif, profesional, dan
                        memberikan manfaat nyata bagi setiap peserta.

                    </p>

                </div>

            </div>

        </section>


        <!-- =====================================
             MOTIVATION SECTION
        ====================================== -->

        <section class="quote-section text-center mb-4">

            <i class="bi bi-quote quote-icon"></i>


            <h4 class="section-title mt-2">

                "Investasi terbaik adalah investasi pada
                pengetahuan dan pengembangan kompetensi."

            </h4>


            <p class="section-description mt-3">

                Terus belajar, terus berkembang,
                dan ciptakan peluang masa depan yang lebih baik.

            </p>

        </section>


    </main>


    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="footer-portal py-4">

        <div class="container">

            <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-center gap-2">

                <div>

                    <strong>
                        Portal Pendataan Pelatihan
                    </strong>

                </div>


                <div>

                    &copy; {{ date('Y') }}
                    Portal Pelatihan.
                    All Rights Reserved.

                </div>

            </div>

        </div>

    </footer>


    <!-- =====================================
         JAVASCRIPT
    ====================================== -->

    <!-- Bootstrap Bundle -->
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}">
    </script>

    <!-- AdminLTE JS -->
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}">
    </script>


    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const html = document.documentElement;

            const toggle = document.getElementById('themeToggle');

            const icon = document.getElementById('themeIcon');

            const text = document.getElementById('themeText');


            /**
             * Terapkan tema.
             */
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


            /**
             * Ambil tema yang tersimpan.
             */
            let savedTheme = 'light';

            try {

                savedTheme =
                    localStorage.getItem('portal-theme') || 'light';

            } catch (error) {

                savedTheme = 'light';

            }


            if (!['light', 'dark'].includes(savedTheme)) {

                savedTheme = 'light';

            }


            applyTheme(savedTheme);


            /**
             * Ganti tema ketika tombol ditekan.
             */
            toggle.addEventListener('click', function () {

                const currentTheme =
                    html.getAttribute('data-bs-theme');

                const newTheme =
                    currentTheme === 'light' ? 'dark' : 'light';


                applyTheme(newTheme);


                try {

                    localStorage.setItem('portal-theme', newTheme);

                } catch (error) {

                    // Tema tetap dapat digunakan
                    // meskipun localStorage tidak tersedia.

                }

            });

        });

    </script>

</body>

</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Formulir Pendaftaran Peserta Pelatihan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            font-family: Arial, sans-serif;
            color: #344054;
        }

        .page-header {
            background: linear-gradient(135deg, #123c69, #176b87);
            color: white;
            padding: 45px 20px 85px;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 28px;
        }

        .page-header p {
            color: #e0edf7;
            margin-bottom: 0;
        }

        .form-wrapper {
            max-width: 950px;
            margin: -55px auto 50px;
            padding: 0 15px;
        }

        .form-card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(16, 24, 40, .08);
            overflow: hidden;
        }

        .form-card-header {
            padding: 25px 30px;
            border-bottom: 1px solid #eaecf0;
        }

        .form-card-body {
            padding: 30px;
        }

        .section-heading {
            font-size: 17px;
            font-weight: 700;
            color: #17466c;
            padding-bottom: 12px;
            margin: 10px 0 22px;
            border-bottom: 1px solid #e5eaf0;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #344054;
        }

        .form-control, .form-select {
            min-height: 44px;
            border-radius: 7px;
            border-color: #d0d5dd;
        }

        textarea.form-control {
            min-height: 100px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #176b87;
            box-shadow: 0 0 0 .2rem rgba(23, 107, 135, .12);
        }

        .required {
            color: #dc3545;
        }

        .upload-box {
            border: 1px dashed #b8c7d8;
            background: #f8fafc;
            padding: 17px;
            border-radius: 8px;
            height: 100%;
        }

        .upload-box small {
            color: #667085;
        }

        .btn-submit {
            background: #176b87;
            border-color: #176b87;
            color: white;
            min-height: 48px;
            font-weight: 600;
            padding: 10px 28px;
        }

        .btn-submit:hover {
            background: #12536b;
            color: white;
        }

        .footer-text {
            color: #98a2b3;
            font-size: 13px;
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 35px 18px 75px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .form-card-body {
                padding: 20px;
            }

            .form-card-header {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="page-header text-center">
        <div class="container">
            <div class="mb-3">
                <i class="bi bi-mortarboard-fill fs-1"></i>
            </div>

            <h1>Formulir Pendaftaran Peserta</h1>
            <p>Silakan lengkapi data diri Anda untuk mengikuti program pelatihan.</p>
        </div>
    </div>

    {{-- FORM --}}
    <div class="form-wrapper">

        <div class="form-card">

            <div class="form-card-header">
                <h5 class="fw-bold mb-2">Pendaftaran Peserta Pelatihan</h5>
                <p class="text-muted small mb-0">
                    Isilah formulir berikut dengan data yang benar dan sesuai dokumen resmi.
                    Tanda <span class="required">*</span> wajib diisi.
                </p>
            </div>

            <div class="form-card-body">

                {{-- ERROR VALIDATION --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Terdapat kesalahan pada formulir.
                        </div>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- SUCCESS MESSAGE --}}
                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('input-data-peserta.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- BAGIAN 1 --}}
                    <h5 class="section-heading">
                        <i class="bi bi-person-vcard me-2"></i>
                        A. Identitas Peserta
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}"
                                   placeholder="Masukkan nama lengkap"
                                   maxlength="150"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nomor HP / WhatsApp <span class="required">*</span>
                            </label>
                            <input type="tel"
                                   name="no_hp_wa"
                                   class="form-control @error('no_hp_wa') is-invalid @enderror"
                                   value="{{ old('no_hp_wa') }}"
                                   placeholder="Contoh: 081234567890"
                                   maxlength="20"
                                   required>
                            @error('no_hp_wa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                NIK <span class="required">*</span>
                            </label>
                            <input type="text"
                                   name="nik"
                                   class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik') }}"
                                   placeholder="Masukkan 16 digit NIK"
                                   minlength="16"
                                   maxlength="16"
                                   inputmode="numeric"
                                   required>
                            <small class="text-muted">NIK harus terdiri dari 16 digit.</small>
                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   maxlength="150">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text"
                                   name="tempat_lahir"
                                   class="form-control"
                                   value="{{ old('tempat_lahir') }}"
                                   placeholder="Kota tempat lahir">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date"
                                   name="tanggal_lahir"
                                   class="form-control"
                                   value="{{ old('tanggal_lahir') }}">
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        </div>

                    </div>

                    {{-- BAGIAN 2 --}}
                    <h5 class="section-heading mt-4">
                        <i class="bi bi-mortarboard me-2"></i>
                        B. Informasi Pendidikan
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <select name="pendidikan_terakhir" class="form-select">
                                <option value="">-- Pilih Pendidikan --</option>
                                @foreach (['SD','SMP','SMA','SMK','D1','D2','D3','D4','S1','S2','S3'] as $item)
                                    <option value="{{ $item }}"
                                        {{ old('pendidikan_terakhir') == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nomor Ijazah</label>
                            <input type="text"
                                   name="no_ijasah"
                                   class="form-control"
                                   value="{{ old('no_ijasah') }}"
                                   placeholder="Masukkan nomor ijazah">
                        </div>

                    </div>

                    {{-- BAGIAN 3 --}}
                    <h5 class="section-heading mt-4">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>
                        C. Upload Dokumen
                    </h5>

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle me-1"></i>
                        Upload dokumen dengan format JPG, JPEG, PNG atau PDF.
                        Ukuran maksimal setiap file adalah 5 MB.
                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <div class="upload-box">
                                <label class="form-label">
                                    Foto KTP
                                </label>
                                <input type="file"
                                       name="foto_ktp"
                                       class="form-control @error('foto_ktp') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <small>Upload KTP yang masih terbaca.</small>
                                @error('foto_ktp')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="upload-box">
                                <label class="form-label">
                                    Scan Siap Kerja
                                </label>
                                <input type="file"
                                       name="scan_siap_kerja"
                                       class="form-control @error('scan_siap_kerja') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <small>Upload dokumen siap kerja.</small>
                                @error('scan_siap_kerja')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="upload-box">
                                <label class="form-label">
                                    Scan Ijazah SMA
                                </label>
                                <input type="file"
                                       name="scan_ijazah_sma"
                                       class="form-control @error('scan_ijazah_sma') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <small>Upload scan ijazah terakhir.</small>
                                @error('scan_ijazah_sma')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- BAGIAN 4 --}}
                    <h5 class="section-heading mt-4">
                        <i class="bi bi-clipboard-check me-2"></i>
                        D. Kesediaan Peserta
                    </h5>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Bersedia Mengikuti Pelatihan?
                                <span class="required">*</span>
                            </label>

                            <select name="bersedia_ikut_pelatihan"
                                    class="form-select @error('bersedia_ikut_pelatihan') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Jawaban --</option>
                                <option value="1"
                                    {{ old('bersedia_ikut_pelatihan') === '1' ? 'selected' : '' }}>
                                    Ya, Bersedia
                                </option>
                                <option value="0"
                                    {{ old('bersedia_ikut_pelatihan') === '0' ? 'selected' : '' }}>
                                    Tidak Bersedia
                                </option>
                            </select>

                            @error('bersedia_ikut_pelatihan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Sudah Bergabung Grup WhatsApp?
                                <span class="required">*</span>
                            </label>

                            <select name="join_group_wa"
                                    class="form-select @error('join_group_wa') is-invalid @enderror"
                                    required>
                                <option value="">-- Pilih Jawaban --</option>
                                <option value="1"
                                    {{ old('join_group_wa') === '1' ? 'selected' : '' }}>
                                    Ya, Sudah Bergabung
                                </option>
                                <option value="0"
                                    {{ old('join_group_wa') === '0' ? 'selected' : '' }}>
                                    Belum Bergabung
                                </option>
                            </select>

                            @error('join_group_wa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- PERNYATAAN --}}
                    <div class="alert alert-light border mt-3">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="persetujuan"
                                   required>

                            <label class="form-check-label small" for="persetujuan">
                                Saya menyatakan bahwa data yang saya isi adalah benar
                                dan dapat dipertanggungjawabkan.
                            </label>
                        </div>
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-send me-2"></i>
                            Kirim Pendaftaran
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <div class="text-center mt-4 footer-text">
            &copy; {{ date('Y') }} Sistem Pendaftaran Peserta Pelatihan.
            Seluruh hak cipta dilindungi.
        </div>

    </div>

</body>
</html>

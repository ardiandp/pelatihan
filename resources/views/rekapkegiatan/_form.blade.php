<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input Anda:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h5 class="text-primary mb-3">
        <i class="bi bi-clipboard-data me-1" aria-hidden="true"></i>Informasi Kegiatan
    </h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="program_pelatihan" class="form-label">
                Program Pelatihan <span class="text-danger">*</span>
            </label>
            <input id="program_pelatihan" type="text" name="program_pelatihan"
                class="form-control @error('program_pelatihan') is-invalid @enderror"
                value="{{ old('program_pelatihan', $rekapKegiatan?->program_pelatihan) }}"
                maxlength="255" required>
            @error('program_pelatihan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="pic_bpkk_bbpk" class="form-label">
                PIC BPKK/BBPK <span class="text-danger">*</span>
            </label>
            <input id="pic_bpkk_bbpk" type="text" name="pic_bpkk_bbpk"
                class="form-control @error('pic_bpkk_bbpk') is-invalid @enderror"
                value="{{ old('pic_bpkk_bbpk', $rekapKegiatan?->pic_bpkk_bbpk) }}"
                maxlength="255" required>
            @error('pic_bpkk_bbpk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="lokasi" class="form-label">
                Lokasi <span class="text-danger">*</span>
            </label>
            <input id="lokasi" type="text" name="lokasi"
                class="form-control @error('lokasi') is-invalid @enderror"
                value="{{ old('lokasi', $rekapKegiatan?->lokasi) }}"
                maxlength="255" required>
            @error('lokasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="asal_organisasi" class="form-label">
                Asal Organisasi <span class="text-danger">*</span>
            </label>
            <input id="asal_organisasi" type="text" name="asal_organisasi"
                class="form-control @error('asal_organisasi') is-invalid @enderror"
                value="{{ old('asal_organisasi', $rekapKegiatan?->asal_organisasi) }}"
                maxlength="255" required>
            @error('asal_organisasi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr>

    <h5 class="text-primary mb-3">
        <i class="bi bi-person-badge me-1" aria-hidden="true"></i>Informasi Instruktur &amp; Periode
    </h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama_instruktur" class="form-label">
                Nama Instruktur <span class="text-danger">*</span>
            </label>
            <input id="nama_instruktur" type="text" name="nama_instruktur"
                class="form-control @error('nama_instruktur') is-invalid @enderror"
                value="{{ old('nama_instruktur', $rekapKegiatan?->nama_instruktur) }}"
                maxlength="255" required>
            @error('nama_instruktur')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="jp" class="form-label">
                Jumlah JP <span class="text-danger">*</span>
            </label>
            <input id="jp" type="number" name="jp" min="0"
                class="form-control @error('jp') is-invalid @enderror"
                value="{{ old('jp', $rekapKegiatan?->jp ?? 0) }}"
                required>
            @error('jp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="tanggal_mulai_pelatihan" class="form-label">
                Tanggal Mulai Pelatihan <span class="text-danger">*</span>
            </label>
            <input id="tanggal_mulai_pelatihan" type="date" name="tanggal_mulai_pelatihan"
                class="form-control @error('tanggal_mulai_pelatihan') is-invalid @enderror"
                value="{{ old('tanggal_mulai_pelatihan', $rekapKegiatan?->tanggal_mulai_pelatihan?->format('Y-m-d')) }}"
                required>
            @error('tanggal_mulai_pelatihan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="tanggal_selesai_pelatihan" class="form-label">
                Tanggal Selesai Pelatihan <span class="text-danger">*</span>
            </label>
            <input id="tanggal_selesai_pelatihan" type="date" name="tanggal_selesai_pelatihan"
                class="form-control @error('tanggal_selesai_pelatihan') is-invalid @enderror"
                value="{{ old('tanggal_selesai_pelatihan', $rekapKegiatan?->tanggal_selesai_pelatihan?->format('Y-m-d')) }}"
                required>
            @error('tanggal_selesai_pelatihan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr>

    <h5 class="text-primary mb-3">
        <i class="bi bi-bank me-1" aria-hidden="true"></i>Identitas &amp; Rekening
    </h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nik" class="form-label">
                NIK <span class="text-danger">*</span>
            </label>
            <input id="nik" type="text" name="nik" maxlength="16" inputmode="numeric"
                class="form-control @error('nik') is-invalid @enderror"
                value="{{ old('nik', $rekapKegiatan?->nik) }}"
                placeholder="16 digit NIK" required>
            @error('nik')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="npwp" class="form-label">NPWP</label>
            <input id="npwp" type="text" name="npwp" maxlength="30"
                class="form-control @error('npwp') is-invalid @enderror"
                value="{{ old('npwp', $rekapKegiatan?->npwp) }}">
            @error('npwp')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="bank" class="form-label">Bank</label>
            <input id="bank" type="text" name="bank" maxlength="100"
                class="form-control @error('bank') is-invalid @enderror"
                value="{{ old('bank', $rekapKegiatan?->bank) }}"
                placeholder="Contoh: BRI, BNI, BCA, Mandiri">
            @error('bank')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="nomor_rekening" class="form-label">Nomor Rekening</label>
            <input id="nomor_rekening" type="text" name="nomor_rekening" maxlength="50"
                class="form-control @error('nomor_rekening') is-invalid @enderror"
                value="{{ old('nomor_rekening', $rekapKegiatan?->nomor_rekening) }}">
            @error('nomor_rekening')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr>

    <h5 class="text-primary mb-3">
        <i class="bi bi-cash-stack me-1" aria-hidden="true"></i>Perhitungan Honorarium &amp; Status
    </h5>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="jumlah_instruktur" class="form-label">
                Jumlah Instruktur <span class="text-danger">*</span>
            </label>
            <input id="jumlah_instruktur" type="number" name="jumlah_instruktur" min="1"
                class="form-control @error('jumlah_instruktur') is-invalid @enderror"
                value="{{ old('jumlah_instruktur', $rekapKegiatan?->jumlah_instruktur ?? 1) }}"
                required>
            @error('jumlah_instruktur')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="harga_sat" class="form-label">
                Harga Satuan <span class="text-danger">*</span>
            </label>
            <input id="harga_sat" type="number" name="harga_sat" step="0.01" min="0"
                class="form-control @error('harga_sat') is-invalid @enderror"
                value="{{ old('harga_sat', $rekapKegiatan?->harga_sat ?? 0) }}"
                required>
            @error('harga_sat')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="jumlah" class="form-label">
                Jumlah <span class="text-danger">*</span>
            </label>
            <input id="jumlah" type="number" name="jumlah" step="0.01" min="0"
                class="form-control @error('jumlah') is-invalid @enderror"
                value="{{ old('jumlah', $rekapKegiatan?->jumlah ?? 0) }}"
                required>
            @error('jumlah')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="pph_21" class="form-label">
                PPh 21 <span class="text-danger">*</span>
            </label>
            <input id="pph_21" type="number" name="pph_21" step="0.01" min="0"
                class="form-control @error('pph_21') is-invalid @enderror"
                value="{{ old('pph_21', $rekapKegiatan?->pph_21 ?? 0) }}"
                required>
            @error('pph_21')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="jumlah_diterima" class="form-label">
                Jumlah Diterima <span class="text-danger">*</span>
            </label>
            <input id="jumlah_diterima" type="number" name="jumlah_diterima" step="0.01" min="0"
                class="form-control @error('jumlah_diterima') is-invalid @enderror"
                value="{{ old('jumlah_diterima', $rekapKegiatan?->jumlah_diterima ?? 0) }}"
                required>
            @error('jumlah_diterima')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="status_pengajuan" class="form-label">Status Pengajuan</label>
            <select id="status_pengajuan" name="status_pengajuan"
                class="form-select @error('status_pengajuan') is-invalid @enderror">
                @foreach (['Draft', 'Diajukan', 'Disetujui', 'Ditolak', 'Selesai'] as $statusOption)
                    <option value="{{ $statusOption }}"
                        @selected(old('status_pengajuan', $rekapKegiatan?->status_pengajuan ?? 'Draft') === $statusOption)>
                        {{ $statusOption }}
                    </option>
                @endforeach
            </select>
            @error('status_pengajuan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="card-footer d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1" aria-hidden="true"></i>{{ $submitLabel }}
    </button>
    <a href="{{ route('rekap-kegiatan.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
    </a>
</div>

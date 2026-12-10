<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input id="nama" name="nama" type="text"
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $calonPesertaPelatihan->nama) }}" maxlength="255" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="nik" class="form-label">NIK</label>
            <input id="nik" name="nik" type="text" inputmode="numeric"
                class="form-control @error('nik') is-invalid @enderror"
                value="{{ old('nik', $calonPesertaPelatihan->nik) }}" maxlength="16" required>
            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
            <input id="tempat_lahir" name="tempat_lahir" type="text"
                class="form-control @error('tempat_lahir') is-invalid @enderror"
                value="{{ old('tempat_lahir', $calonPesertaPelatihan->tempat_lahir) }}" maxlength="255" required>
            @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
            <input id="tanggal_lahir" name="tanggal_lahir" type="date"
                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                value="{{ old('tanggal_lahir', $calonPesertaPelatihan->tanggal_lahir?->format('Y-m-d')) }}" required>
            @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
            <input id="pendidikan_terakhir" name="pendidikan_terakhir" type="text"
                class="form-control @error('pendidikan_terakhir') is-invalid @enderror"
                value="{{ old('pendidikan_terakhir', $calonPesertaPelatihan->pendidikan_terakhir) }}"
                maxlength="255" required>
            @error('pendidikan_terakhir') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="nomor_hp" class="form-label">Nomor HP</label>
            <input id="nomor_hp" name="nomor_hp" type="tel"
                class="form-control @error('nomor_hp') is-invalid @enderror"
                value="{{ old('nomor_hp', $calonPesertaPelatihan->nomor_hp) }}" maxlength="20" required>
            @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" name="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $calonPesertaPelatihan->email) }}" maxlength="255" required>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-12 mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3"
                class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $calonPesertaPelatihan->alamat) }}</textarea>
            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="ijazah" class="form-label">Nomor Ijazah <span class="text-body-secondary">(opsional)</span></label>
            <input id="ijazah" name="ijazah" type="text"
                class="form-control @error('ijazah') is-invalid @enderror"
                value="{{ old('ijazah', $calonPesertaPelatihan->ijazah) }}" maxlength="255">
            @error('ijazah') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>
<div class="card-footer d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1" aria-hidden="true"></i>Simpan
    </button>
    <a href="{{ route('calon-peserta-pelatihan.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

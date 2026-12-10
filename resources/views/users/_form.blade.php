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

    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Kata sandi</label>
        <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror"
            autocomplete="new-password" minlength="8" @required(! $user->exists)>
        @if ($user->exists)
            <div class="form-text">Kosongkan jika tidak ingin mengganti kata sandi.</div>
        @else
            <div class="form-text">Minimal 8 karakter.</div>
        @endif
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="form-control"
            autocomplete="new-password" minlength="8" @required(! $user->exists)>
    </div>
</div>
<div class="card-footer d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>

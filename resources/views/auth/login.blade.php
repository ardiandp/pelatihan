<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Pelatihan Admin</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/source-sans-3@5.3.1/index.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>
<body class="login-page bg-body-secondary">
<main class="login-box">
    <h1 class="login-logo"><a href="{{ route('login') }}"><b>Pelatihan</b> Admin</a></h1>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk untuk mengelola pengguna</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <label class="visually-hidden" for="email">Email</label>
                <div class="input-group mb-3">
                    <input id="email" name="email" type="email" class="form-control" placeholder="Email"
                        value="{{ old('email') }}" autocomplete="username" required autofocus>
                    <div class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></div>
                </div>
                <label class="visually-hidden" for="password">Kata sandi</label>
                <div class="input-group mb-3">
                    <input id="password" name="password" type="password" class="form-control" placeholder="Kata sandi"
                        autocomplete="current-password" required>
                    <div class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input id="remember" name="remember" type="checkbox" class="form-check-input" value="1"
                            @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>

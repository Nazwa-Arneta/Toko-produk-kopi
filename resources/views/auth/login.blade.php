<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin - Hanover Roasters</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hanover.css') }}" rel="stylesheet">
    <style>
        body.login-page { min-height: 100vh; background: #1E1610 url('{{ asset('images/login-bg.jpg') }}') center/cover no-repeat; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .login-card { width: 100%; max-width: 420px; background: #F5EBD7; border-radius: 8px; padding: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,.45); }
        .login-card h1 { font-size: 1.4rem; letter-spacing: .08em; }
        .identitas { font-size: .78rem; color: #6F6150; }
    </style>
</head>
<body class="login-page">
<div class="login-card">
    <div class="text-center mb-4">
        <h1 class="mb-1">HANOVER ROASTERS - Admin</h1>
        <div class="identitas">{{ config('toko.admin.nama') }} | {{ config('toko.admin.nim') }} | {{ config('toko.admin.kelas') }}</div>
    </div>

    @if (session('warning'))
        <div class="alert alert-warning py-2">{{ session('warning') }}</div>
    @endif
    @error('login')
        <div class="alert alert-danger py-2" role="alert">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.proses') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autocomplete="username" autofocus>
            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input type="password" id="password" name="password" value="" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-hanover w-100 py-2">Masuk</button>
    </form>

    <a href="{{ route('beranda') }}" class="btn btn-outline-hanover w-100 mt-3">Kembali ke Website</a>
</div>
</body>
</html>

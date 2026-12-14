<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Tanikuy</title>
    @include('components.interface-styles')
</head>
<body class="auth-page">
    <main class="login-card">
        <div class="text-center mb-4">
            <div class="login-brand">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-asterisk"></i></span>
                Tanikuy
            </div>
            <h1 class="login-title">Masuk ke Tanikuy</h1>
            <p class="text-muted small mb-0">Kelola stok dan penjualan toko pertanian.</p>
        </div>

        @if(session('error') || $errors->any())
            <div class="alert alert-danger py-2 px-3 small" role="alert">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}"
                           autocomplete="username" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock" aria-hidden="true"></i></span>
                    <input type="password" name="password" id="password" class="form-control"
                           autocomplete="current-password" required>
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                <label for="remember" class="form-check-label small">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-brand w-100">Masuk</button>
        </form>
    </main>
</body>
</html>

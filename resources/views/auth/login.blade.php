<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - APSPROJECT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-login {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            max-width: 420px;
            width: 100%;
        }
        .card-login .card-body { padding: 2.5rem; }
        .brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
            text-decoration: none;
            display: block;
        }
        .form-control { border-radius: .5rem; padding: .75rem 1rem; }
        .btn-login { border-radius: .5rem; padding: .75rem 1rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card card-login">
        <div class="card-body">
            <a href="/" class="brand text-center mb-4">
                <i class="bi bi-fingerprint me-2"></i>APSPROJECT
            </a>
            <p class="text-center text-muted mb-4">Masuk ke dashboard admin</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0 small">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            <p class="text-center text-muted mt-4 mb-0 small">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </p>

            <p class="text-center mt-3 mb-0">
                <a href="/" class="text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
            </p>
        </div>
    </div>
</body>
</html>

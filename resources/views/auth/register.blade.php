<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - APSPROJECT</title>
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
        .card-register {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.15);
            max-width: 420px;
            width: 100%;
        }
        .card-register .card-body { padding: 2.5rem; }
        .brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: #212529;
            text-decoration: none;
            display: block;
        }
        .form-control { border-radius: .5rem; padding: .75rem 1rem; }
        .btn-register { border-radius: .5rem; padding: .75rem 1rem; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card card-register">
        <div class="card-body">
            <a href="/" class="brand text-center mb-4">
                <i class="bi bi-fingerprint me-2"></i>APSPROJECT
            </a>
            <p class="text-center text-muted mb-4">Buat akun admin baru</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <p class="mb-0 small">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100">
                    <i class="bi bi-person-plus me-1"></i> Daftar
                </button>
            </form>

            <p class="text-center text-muted mt-4 mb-0 small">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
            </p>

            <p class="text-center mt-3 mb-0">
                <a href="/" class="text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
            </p>
        </div>
    </div>
</body>
</html>

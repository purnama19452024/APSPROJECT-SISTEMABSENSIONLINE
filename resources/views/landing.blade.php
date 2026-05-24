<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APSPROJECT - Sistem Absensi Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
            color: #fff;
            padding: 100px 0 80px;
        }
        .hero h1 { font-size: 3rem; font-weight: 800; }
        .hero p { font-size: 1.2rem; opacity: .9; }
        .feature-box {
            padding: 2rem;
            border-radius: 1rem;
            transition: transform .3s;
            text-align: center;
        }
        .feature-box:hover { transform: translateY(-5px); }
        .feature-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            font-size: 1.75rem;
            color: #fff;
        }
        .footer { background: #212529; color: rgba(255,255,255,.7); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-fingerprint me-2"></i>APSPROJECT
            </a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route(route_prefix() . '.dashboard') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-shield-lock me-1"></i>Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container text-center">
            <h1 class="mb-3">Sistem Absensi Online</h1>
            <p class="lead mb-4 mx-auto" style="max-width: 600px;">
                Kelola absensi karyawan dengan mudah, cepat, dan akurat. 
                Pantau kehadiran secara real-time dari mana saja.
            </p>
            <div class="d-flex gap-3 justify-content-center">
                @auth
                    <a href="{{ route(route_prefix() . '.dashboard') }}" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-shield-lock me-2"></i>Masuk Admin
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 fw-bold">Fitur Unggulan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-primary">
                            <i class="bi bi-camera"></i>
                        </div>
                        <h5>Absensi Face Recognition</h5>
                        <p class="text-muted mb-0">Absensi menggunakan wajah dengan teknologi AI yang akurat dan cepat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-success">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h5>Lokasi GPS</h5>
                        <p class="text-muted mb-0">Pantau lokasi absensi dengan integrasi GPS untuk verifikasi tempat.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-warning">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                        </div>
                        <h5>Laporan Otomatis</h5>
                        <p class="text-muted mb-0">Generate laporan kehadiran otomatis dalam format PDF dan Excel.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-info">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h5>Jam Real-time</h5>
                        <p class="text-muted mb-0">Sistem mencatat waktu absensi secara real-time sesuai jam masuk/keluar.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-danger">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>Manajemen Karyawan</h5>
                        <p class="text-muted mb-0">Kelola data karyawan dengan database yang terpusat dan aman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box shadow-sm border">
                        <div class="feature-icon bg-secondary">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5>Keamanan Data</h5>
                        <p class="text-muted mb-0">Data absensi dienkripsi dan diamankan dengan sistem terpercaya.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} APSPROJECT. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

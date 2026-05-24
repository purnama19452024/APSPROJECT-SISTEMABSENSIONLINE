<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - APSPROJECT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { overflow-x: hidden; }
        .sidebar {
            min-height: 100vh;
            background: #212529;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .75rem 1.25rem;
            border-radius: .5rem;
            margin: 2px 8px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.1);
        }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .main-content { margin-left: 250px; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: .75rem 1.5rem;
        }
        .content-wrapper { padding: 1.5rem; }
        .sidebar-brand {
            padding: 1rem 1.25rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: block;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand:hover { color: #fff; }
        .card-dashboard {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0 20px rgba(0,0,0,.05);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 1.5rem;
        }
        .sidebar-section {
            color: rgba(255,255,255,.35);
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 1rem 1.25rem .25rem;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        @php
            $role = auth()->user()->role;
            $p = match($role) {
                'admin' => 'admin',
                'supervisor' => 'karyawan',
                'user' => 'user',
                default => 'admin',
            };
            $brand = match($role) {
                'admin' => 'APSPROJECT',
                'supervisor' => 'Karyawan',
                'user' => 'APSPROJECT',
                default => 'APSPROJECT',
            };
        @endphp
        <a href="{{ route($p . '.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-fingerprint"></i> {{ $brand }}
        </a>
        <nav class="nav flex-column mt-2">

            @if ($role === 'user')
                <div class="sidebar-section">Menu</div>
                <a href="{{ route($p . '.attendances.index') }}" class="nav-link {{ request()->routeIs($p . '.attendances.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Absensi
                </a>
                <a href="{{ route($p . '.schedules.index') }}" class="nav-link {{ request()->routeIs($p . '.schedules.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Jadwal
                </a>
                <a href="{{ route($p . '.leaves.index') }}" class="nav-link {{ request()->routeIs($p . '.leaves.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Izin / Cuti
                </a>
                <div class="sidebar-section">Akun</div>
                <a href="{{ route($p . '.profile.index') }}" class="nav-link {{ request()->routeIs($p . '.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Pengaturan Profil
                </a>
            @elseif ($role === 'supervisor')
                <div class="sidebar-section">Menu Karyawan</div>
                <a href="{{ route($p . '.dashboard') }}" class="nav-link {{ request()->routeIs($p . '.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route($p . '.employees.index') }}" class="nav-link {{ request()->routeIs($p . '.employees.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Karyawan
                </a>
                <a href="{{ route($p . '.attendances.index') }}" class="nav-link {{ request()->routeIs($p . '.attendances.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Absensi
                </a>
                <a href="{{ route($p . '.schedules.index') }}" class="nav-link {{ request()->routeIs($p . '.schedules.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Jadwal
                </a>
                <a href="{{ route($p . '.leaves.index') }}" class="nav-link {{ request()->routeIs($p . '.leaves.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Izin / Cuti
                </a>
                <a href="{{ route($p . '.history.index') }}" class="nav-link {{ request()->routeIs($p . '.history.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a href="{{ route($p . '.reports.index') }}" class="nav-link {{ request()->routeIs($p . '.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Laporan
                </a>
                <div class="sidebar-section">Akun</div>
                <a href="{{ route($p . '.profile.index') }}" class="nav-link {{ request()->routeIs($p . '.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Profil Saya
                </a>
            @else
                <a href="{{ route($p . '.dashboard') }}" class="nav-link {{ request()->routeIs($p . '.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route($p . '.employees.index') }}" class="nav-link {{ request()->routeIs($p . '.employees.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Karyawan
                </a>
                <a href="{{ route($p . '.attendances.index') }}" class="nav-link {{ request()->routeIs($p . '.attendances.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i> Absensi
                </a>
                <a href="{{ route($p . '.schedules.index') }}" class="nav-link {{ request()->routeIs($p . '.schedules.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i> Jadwal
                </a>
                <a href="{{ route($p . '.leaves.index') }}" class="nav-link {{ request()->routeIs($p . '.leaves.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Izin / Cuti
                </a>
                <a href="{{ route($p . '.history.index') }}" class="nav-link {{ request()->routeIs($p . '.history.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Riwayat
                </a>
                <a href="{{ route($p . '.reports.index') }}" class="nav-link {{ request()->routeIs($p . '.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text"></i> Laporan
                </a>
                <div class="sidebar-section">Pengaturan</div>
                <a href="{{ route($p . '.users.index') }}" class="nav-link {{ request()->routeIs($p . '.users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i> Users
                </a>
                <a href="{{ route($p . '.settings.index') }}" class="nav-link {{ request()->routeIs($p . '.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Pengaturan
                </a>
                <a href="{{ route($p . '.profile.index') }}" class="nav-link {{ request()->routeIs($p . '.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Profil Saya
                </a>
            @endif

        </nav>
    </div>

    <div class="main-content">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">
                    <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                </span>
                <span class="badge bg-{{ auth()->user()->role == 'admin' ? 'danger' : (auth()->user()->role == 'supervisor' ? 'warning' : 'primary') }} bg-opacity-75">
                    @php
                        $label = match(auth()->user()->role) {
                            'admin' => 'Admin',
                            'supervisor' => 'Karyawan',
                            'user' => 'User',
                            default => auth()->user()->role
                        };
                    @endphp
                    {{ $label }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

<script>
function playNotif() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const g = ctx.createGain();
        g.connect(ctx.destination);
        g.gain.value = 0.15;
        const o = ctx.createOscillator();
        o.type = 'sine';
        o.frequency.setValueAtTime(880, ctx.currentTime);
        o.frequency.setValueAtTime(1100, ctx.currentTime + 0.1);
        o.connect(g);
        o.start(ctx.currentTime);
        o.stop(ctx.currentTime + 0.2);
        setTimeout(() => {
            const o2 = ctx.createOscillator();
            o2.type = 'sine';
            o2.frequency.setValueAtTime(1100, ctx.currentTime);
            o2.connect(g);
            o2.start(ctx.currentTime);
            o2.stop(ctx.currentTime + 0.15);
        }, 150);
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.alert:not(.alert-permanent)').forEach(function(el) {
        playNotif();
        setTimeout(function() { el.classList.add('fade'); setTimeout(function() { el.remove(); }, 300); }, 5000);
    });
});
</script>

</body>
</html>

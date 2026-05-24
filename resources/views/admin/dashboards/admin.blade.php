@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Karyawan</p>
                        <h3 class="fw-bold mb-0">{{ $totalKaryawan }}</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
                <small class="text-success mt-2 d-block">
                    <i class="bi bi-arrow-up"></i> {{ $karyawanBaru }} baru bulan ini
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Hadir Hari Ini</p>
                        <h3 class="fw-bold mb-0">{{ $hadirHariIni }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <small class="text-success mt-2 d-block">
                    <i class="bi bi-arrow-up"></i> {{ $persenHadir }}% kehadiran
                </small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Izin / Sakit</p>
                        <h3 class="fw-bold mb-0">{{ $izinHariIni }}</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Alpha</p>
                        <h3 class="fw-bold mb-0">{{ $alphaHariIni }}</h3>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card card-dashboard">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1"><i class="bi bi-lightning-charge"></i> Absen Cepat</h6>
                    <small class="text-muted">Absen hadir dengan foto selfie, otomatis terisi jam sekarang</small>
                </div>
                <a href="{{ route(route_prefix() . '.attendances.quick') }}" class="btn btn-success">
                    <i class="bi bi-camera-fill"></i> Absen Cepat
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card card-dashboard">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Absensi Hari Ini</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->employee->nama_lengkap }}</td>
                                    <td>{{ $attendance->waktu_masuk ?? '-' }}</td>
                                    <td>{{ $attendance->waktu_keluar ?? '-' }}</td>
                                    <td>
                                        @php
                                            $badge = match($attendance->status) {
                                                'hadir' => $attendance->waktu_masuk && $attendance->waktu_masuk > '08:00:00' ? 'bg-warning text-dark' : 'bg-success',
                                                'izin' => 'bg-info',
                                                'sakit' => 'bg-warning text-dark',
                                                'cuti' => 'bg-secondary',
                                                'alpha' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            $label = match($attendance->status) {
                                                'hadir' => $attendance->waktu_masuk && $attendance->waktu_masuk > '08:00:00' ? 'Terlambat' : 'Hadir',
                                                default => ucfirst($attendance->status)
                                            };
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ $label }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data absensi hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-dashboard">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">Ringkasan</h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <span>Tepat Waktu</span>
                    <span class="fw-bold text-success">{{ $ringkasan['tepat_waktu'] }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Terlambat</span>
                    <span class="fw-bold text-warning">{{ $ringkasan['terlambat'] }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Izin</span>
                    <span class="fw-bold text-info">{{ $ringkasan['izin'] }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Sakit</span>
                    <span class="fw-bold text-secondary">{{ $ringkasan['sakit'] }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Alpha</span>
                    <span class="fw-bold text-danger">{{ $ringkasan['alpha'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

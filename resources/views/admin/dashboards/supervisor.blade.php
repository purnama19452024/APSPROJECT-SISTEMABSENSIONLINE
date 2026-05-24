@extends('layouts.admin')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Karyawan Aktif</p>
                        <h3 class="fw-bold mb-0">{{ $totalKaryawan }}</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-people"></i>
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
                        <p class="text-muted mb-1 small">Hadir Hari Ini</p>
                        <h3 class="fw-bold mb-0">{{ $hadirHariIni }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <small class="text-success mt-2 d-block">{{ $persenHadir }}% kehadiran</small>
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
                        <p class="text-muted mb-1 small">Pending Izin</p>
                        <h3 class="fw-bold mb-0">{{ $pendingIzin }}</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-file-text"></i>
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
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ $attendance->status == 'hadir' ? ($attendance->waktu_masuk && $attendance->waktu_masuk > '08:00:00' ? 'Terlambat' : 'Hadir') : ucfirst($attendance->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Belum ada data absensi hari ini.</td></tr>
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
                <h6 class="fw-bold mb-0">Pengajuan Izin Menunggu</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Karyawan</th>
                                <th>Jenis</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentLeaves as $leave)
                                <tr>
                                    <td>{{ $leave->employee->nama_lengkap }}</td>
                                    <td><span class="badge bg-info">{{ ucfirst($leave->jenis) }}</span></td>
                                    <td><span class="badge bg-warning text-dark">Menunggu</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada pengajuan menunggu.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($pendingIzin > 0)
                <div class="card-footer bg-white border-0 text-end">
                    <a href="{{ route(route_prefix() . '.leaves.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

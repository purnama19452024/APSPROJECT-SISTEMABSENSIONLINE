@extends('layouts.admin')

@section('title', 'Dashboard Saya')

@section('content')
@if (!$employee)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Anda belum terdaftar sebagai karyawan. Hubungi admin untuk mendaftarkan akun Anda.
    </div>
@else
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1 small">Status Absensi Hari Ini</p>
                            <h3 class="fw-bold mb-0 {{ $attendanceToday ? 'text-success' : 'text-secondary' }}">
                                {{ $attendanceToday ? ucfirst($attendanceToday->status) : 'Belum Absen' }}
                            </h3>
                        </div>
                        <div class="stat-icon {{ $attendanceToday ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                    @if ($attendanceToday && $attendanceToday->waktu_masuk)
                        <small class="text-muted mt-2 d-block">
                            <i class="bi bi-clock"></i> Masuk: {{ $attendanceToday->waktu_masuk }}
                            @if ($attendanceToday->waktu_keluar)
                                | Keluar: {{ $attendanceToday->waktu_keluar }}
                            @endif
                        </small>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-6">
                    <div class="card card-dashboard h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <p class="text-muted mb-2 small">Absen Cepat</p>
                            <a href="{{ route(route_prefix() . '.attendances.quick') }}" class="btn btn-success btn-sm">
                                <i class="bi bi-camera-fill"></i> Foto Selfie
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card card-dashboard h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <p class="text-muted mb-2 small">Absen Lengkap</p>
                            <a href="{{ route(route_prefix() . '.attendances.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg"></i> Form Absensi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard">
                <div class="card-body text-center">
                    <p class="text-muted mb-2 small">Ajukan Izin</p>
                    <a href="{{ route(route_prefix() . '.leaves.create') }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-file-text"></i> Izin / Cuti
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">Riwayat Absensi (5 Terakhir)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentAttendances as $attendance)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d/m/Y') }}</td>
                                        <td>{{ $attendance->waktu_masuk ?? '-' }}</td>
                                        <td>{{ $attendance->waktu_keluar ?? '-' }}</td>
                                        <td>
                                            @php
                                                $badge = match($attendance->status) {
                                                    'hadir' => 'bg-success',
                                                    'izin' => 'bg-info',
                                                    'sakit' => 'bg-warning text-dark',
                                                    'cuti' => 'bg-secondary',
                                                    'alpha' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badge }}">{{ ucfirst($attendance->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada riwayat absensi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header bg-white border-0 pt-3">
                    <h6 class="fw-bold mb-0">Riwayat Izin / Cuti (5 Terakhir)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pendingLeaves as $leave)
                                    <tr>
                                        <td><span class="badge bg-info">{{ ucfirst($leave->jenis) }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($leave->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($leave->tanggal_selesai)->format('d/m/Y') }}</td>
                                        <td>
                                            @php
                                                $badge = match($leave->status) {
                                                    'menunggu' => 'bg-warning text-dark',
                                                    'disetujui' => 'bg-success',
                                                    'ditolak' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                            @endphp
                                            <span class="badge {{ $badge }}">{{ ucfirst($leave->status) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Belum ada pengajuan izin.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Laporan Absensi</h5>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="bulan" class="form-select">
                    @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $i => $nama)
                        <option value="{{ $i + 1 }}" {{ ($bulan ?? now()->month) == $i + 1 ? 'selected' : '' }}>{{ $nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tahun" class="form-select">
                    @for ($t = now()->year - 2; $t <= now()->year + 1; $t++)
                        <option value="{{ $t }}" {{ ($tahun ?? now()->year) == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <select name="employee_id" class="form-select">
                    <option value="">Semua Karyawan</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                            {{ $employee->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-file-text"></i> Tampilkan</button>
            </div>
        </form>

        <div class="row g-3 mb-4">
            <div class="col-md-2">
                <div class="border rounded p-3 text-center">
                    <small class="text-muted d-block">Total</small>
                    <h4 class="fw-bold mb-0">{{ $total }}</h4>
                </div>
            </div>
            <div class="col-md-2">
                <div class="border rounded p-3 text-center bg-success bg-opacity-10">
                    <small class="text-muted d-block">Hadir</small>
                    <h4 class="fw-bold mb-0 text-success">{{ $rekap['hadir'] }}</h4>
                </div>
            </div>
            <div class="col-md-2">
                <div class="border rounded p-3 text-center bg-info bg-opacity-10">
                    <small class="text-muted d-block">Izin</small>
                    <h4 class="fw-bold mb-0 text-info">{{ $rekap['izin'] }}</h4>
                </div>
            </div>
            <div class="col-md-2">
                <div class="border rounded p-3 text-center bg-warning bg-opacity-10">
                    <small class="text-muted d-block">Sakit</small>
                    <h4 class="fw-bold mb-0 text-warning">{{ $rekap['sakit'] }}</h4>
                </div>
            </div>
            <div class="col-md-2">
                <div class="border rounded p-3 text-center bg-secondary bg-opacity-10">
                    <small class="text-muted d-block">Cuti</small>
                    <h4 class="fw-bold mb-0 text-secondary">{{ $rekap['cuti'] }}</h4>
                </div>
            </div>
            <div class="col-md-2">
                <div class="border rounded p-3 text-center bg-danger bg-opacity-10">
                    <small class="text-muted d-block">Alpha</small>
                    <h4 class="fw-bold mb-0 text-danger">{{ $rekap['alpha'] }}</h4>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->employee->nama_lengkap }}</td>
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
                            <td>{{ $attendance->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada data untuk periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

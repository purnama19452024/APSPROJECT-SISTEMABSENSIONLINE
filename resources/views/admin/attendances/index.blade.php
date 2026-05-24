@extends('layouts.admin')

@section('title', 'Absensi')

@php $isUser = auth()->user()->role === 'user'; @endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-semibold">Absensi</h5>
    <div class="d-flex gap-2">
        <a href="{{ route(route_prefix() . '.attendances.quick') }}" class="btn btn-success btn-sm">
            <i class="bi bi-camera-fill"></i> Absen Cepat
        </a>
        <a href="{{ route(route_prefix() . '.attendances.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Catat Absensi
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card card-dashboard border-0 shadow-sm">
    <div class="card-body p-0">
        @if (!$isUser)
        <div class="px-3 pt-3">
            <form method="GET" class="row g-2">
                <div class="col-md-3">
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal', date('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="cuti" {{ request('status') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                        <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-filter"></i> Filter</button>
                </div>
            </form>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        @if (!$isUser) <th class="fw-semibold ps-3">Nama</th> @endif
                        <th class="fw-semibold">Tanggal</th>
                        <th class="fw-semibold text-center">Masuk</th>
                        <th class="fw-semibold text-center">Keluar</th>
                        <th class="fw-semibold text-center">Status</th>
                        <th class="fw-semibold text-center">Lampiran</th>
                        <th>Keterangan</th>
                        <th class="fw-semibold text-center pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr class="border-bottom">
                            @if (!$isUser)
                                <td class="ps-3">{{ $attendance->employee->nama_lengkap ?? '-' }}</td>
                            @endif
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d/m/Y') }}</td>
                            <td class="text-center text-nowrap">{{ $attendance->waktu_masuk ? \Carbon\Carbon::parse($attendance->waktu_masuk)->format('H:i') : '-' }}</td>
                            <td class="text-center text-nowrap">{{ $attendance->waktu_keluar ? \Carbon\Carbon::parse($attendance->waktu_keluar)->format('H:i') : '-' }}</td>
                            <td class="text-center">
                                @php
                                    $isTerlambat = $attendance->status == 'hadir' && $attendance->waktu_masuk && $attendance->waktu_masuk > '08:00:00';
                                    $badge = match(true) {
                                        $isTerlambat => 'bg-warning-subtle text-warning-emphasis',
                                        $attendance->status == 'hadir' => 'bg-success-subtle text-success-emphasis',
                                        $attendance->status == 'izin' => 'bg-info-subtle text-info-emphasis',
                                        $attendance->status == 'sakit' => 'bg-warning-subtle text-warning-emphasis',
                                        $attendance->status == 'cuti' => 'bg-secondary-subtle text-secondary-emphasis',
                                        $attendance->status == 'alpha' => 'bg-danger-subtle text-danger-emphasis',
                                        default => 'bg-light text-muted'
                                    };
                                @endphp
                                <span class="badge fw-normal px-2 py-1 {{ $badge }}">
                                    {{ $isTerlambat ? 'Terlambat' : ucfirst($attendance->status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if ($attendance->foto || ($attendance->latitude && $attendance->longitude))
                                    <div class="d-flex gap-1 justify-content-center">
                                        @if ($attendance->foto)
                                            <a href="{{ asset('storage/' . $attendance->foto) }}" target="_blank" class="btn btn-sm btn-outline-secondary px-1 py-0" title="Lihat Foto">
                                                <i class="bi bi-image"></i>
                                            </a>
                                        @endif
                                        @if ($attendance->latitude && $attendance->longitude)
                                            <a href="https://www.google.com/maps?q={{ $attendance->latitude }},{{ $attendance->longitude }}" target="_blank" class="btn btn-sm btn-outline-secondary px-1 py-0" title="Lihat di Google Maps">
                                                <i class="bi bi-geo-alt"></i>
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $attendance->keterangan ? Str::limit($attendance->keterangan, 35) : '-' }}</td>
                            <td class="text-center pe-3">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route(route_prefix() . '.attendances.edit', $attendance) }}" class="btn btn-sm btn-outline-warning px-1 py-0" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if (!$isUser)
                                        <form action="{{ route(route_prefix() . '.attendances.destroy', $attendance) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger px-1 py-0" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isUser ? 7 : 8 }}" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <span class="text-muted">Belum ada data absensi.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($attendances->hasPages())
            <div class="px-3 py-3 border-top">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
@endSection

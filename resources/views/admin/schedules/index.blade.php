@extends('layouts.admin')

@section('title', 'Jadwal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Jadwal</h5>
    @if (auth()->user()->role === 'admin')
        <a href="{{ route(route_prefix() . '.schedules.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('info'))
    <div class="alert alert-info">{{ session('info') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card card-dashboard">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="tipe" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="shift" {{ request('tipe') == 'shift' ? 'selected' : '' }}>Shift</option>
                    <option value="meeting" {{ request('tipe') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                    <option value="training" {{ request('tipe') == 'training' ? 'selected' : '' }}>Training</option>
                    <option value="event" {{ request('tipe') == 'event' ? 'selected' : '' }}>Event</option>
                    <option value="libur" {{ request('tipe') == 'libur' ? 'selected' : '' }}>Libur</option>
                    <option value="other" {{ request('tipe') == 'other' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tipe</th>
                        @if (auth()->user()->role === 'admin')
                            <th>Dibuat Oleh</th>
                        @endif
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>
                                <span class="d-inline-block px-2 py-1 rounded" style="background: {{ $schedule->warna ?? '#e9ecef' }}20; border-left: 3px solid {{ $schedule->warna ?? '#6c757d' }}">
                                    {{ $schedule->judul }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($schedule->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                @if ($schedule->waktu_mulai)
                                    {{ \Carbon\Carbon::parse($schedule->waktu_mulai)->format('H:i') }}
                                    @if ($schedule->waktu_selesai)
                                        - {{ \Carbon\Carbon::parse($schedule->waktu_selesai)->format('H:i') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @php
                                    $badge = match($schedule->tipe) {
                                        'shift' => 'bg-primary',
                                        'meeting' => 'bg-info',
                                        'training' => 'bg-success',
                                        'event' => 'bg-warning text-dark',
                                        'libur' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    $label = match($schedule->tipe) {
                                        'shift' => 'Shift',
                                        'meeting' => 'Meeting',
                                        'training' => 'Training',
                                        'event' => 'Event',
                                        'libur' => 'Libur',
                                        default => 'Lainnya'
                                    };
                                @endphp
                                <span class="badge {{ $badge }}">{{ $label }}</span>
                            </td>
                            @if (auth()->user()->role === 'admin')
                                <td>{{ $schedule->creator->name }}</td>
                            @endif
                            <td class="text-nowrap">
                                <div class="d-flex gap-1">
                                    @php $ikut = $schedule->attendees->contains('id', auth()->id()); @endphp
                                    @if ($ikut)
                                        <span class="btn btn-success btn-sm disabled opacity-50">
                                            <i class="bi bi-check-lg"></i> Sudah
                                        </span>
                                    @else
                                        <form action="{{ route(route_prefix() . '.schedules.attend', $schedule) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-success btn-sm" title="Ikuti Kegiatan">
                                                <i class="bi bi-check-circle"></i> Ikuti
                                            </button>
                                        </form>
                                    @endif
                                    @if (auth()->user()->role === 'admin')
                                        <a href="{{ route(route_prefix() . '.schedules.edit', $schedule) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route(route_prefix() . '.schedules.destroy', $schedule) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="text-center py-4 text-muted">Belum ada jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $schedules->links() }}
    </div>
</div>
@endsection

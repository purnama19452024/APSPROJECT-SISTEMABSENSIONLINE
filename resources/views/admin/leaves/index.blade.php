@extends('layouts.admin')

@section('title', 'Pengajuan Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Pengajuan Izin / Cuti</h5>
    <a href="{{ route(route_prefix() . '.leaves.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Ajukan Izin
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card card-dashboard">
    <div class="card-body">
        @if (auth()->user()->role !== 'user')
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </form>
        @endif

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        @if (auth()->user()->role !== 'user')
                            <th>Karyawan</th>
                        @endif
                        <th>Jenis</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        @if (auth()->user()->role !== 'user')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leaves as $leave)
                        <tr>
                            @if (auth()->user()->role !== 'user')
                                <td>{{ $leave->employee->nama_lengkap }}</td>
                            @endif
                            <td><span class="badge bg-info">{{ ucfirst($leave->jenis) }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($leave->tanggal_mulai)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($leave->tanggal_selesai)->format('d/m/Y') }}</td>
                            <td>{{ Str::limit($leave->alasan, 30) }}</td>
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
                            @if (auth()->user()->role !== 'user')
                                <td>
                                    <a href="{{ route(route_prefix() . '.leaves.edit', $leave) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route(route_prefix() . '.leaves.destroy', $leave) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada pengajuan izin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $leaves->links() }}
    </div>
</div>
@endsection

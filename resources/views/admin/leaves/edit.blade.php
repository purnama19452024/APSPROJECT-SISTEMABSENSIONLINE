@extends('layouts.admin')

@section('title', 'Verifikasi Izin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Verifikasi Izin</h5>
    <a href="{{ route(route_prefix() . '.leaves.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><th>Karyawan</th><td>{{ $leave->employee->nama_lengkap }}</td></tr>
                    <tr><th>Jenis</th><td><span class="badge bg-info">{{ ucfirst($leave->jenis) }}</span></td></tr>
                    <tr><th>Tanggal</th><td>{{ \Carbon\Carbon::parse($leave->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($leave->tanggal_selesai)->format('d/m/Y') }}</td></tr>
                    <tr><th>Alasan</th><td>{{ $leave->alasan }}</td></tr>
                    <tr><th>Status</th>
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
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route(route_prefix() . '.leaves.update', $leave) }}">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="menunggu" {{ old('status', $leave->status) == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ old('status', $leave->status) == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ old('status', $leave->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $leave->keterangan) }}">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

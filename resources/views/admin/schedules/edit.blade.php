@extends('layouts.admin')

@section('title', 'Edit Jadwal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Edit Jadwal</h5>
    <a href="{{ route(route_prefix() . '.schedules.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ route(route_prefix() . '.schedules.update', $schedule) }}">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $schedule->judul) }}" required>
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tipe</label>
                    <select name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                        <option value="">-- Pilih --</option>
                        <option value="shift" {{ old('tipe', $schedule->tipe) == 'shift' ? 'selected' : '' }}>Shift</option>
                        <option value="meeting" {{ old('tipe', $schedule->tipe) == 'meeting' ? 'selected' : '' }}>Meeting</option>
                        <option value="training" {{ old('tipe', $schedule->tipe) == 'training' ? 'selected' : '' }}>Training</option>
                        <option value="event" {{ old('tipe', $schedule->tipe) == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="libur" {{ old('tipe', $schedule->tipe) == 'libur' ? 'selected' : '' }}>Libur</option>
                        <option value="other" {{ old('tipe', $schedule->tipe) == 'other' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Warna (opsional)</label>
                    <input type="color" name="warna" class="form-control form-control-color @error('warna') is-invalid @enderror" value="{{ old('warna', $schedule->warna ?? '#0d6efd') }}">
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $schedule->tanggal) }}" required>
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Waktu Mulai (opsional)</label>
                    <input type="time" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', $schedule->waktu_mulai) }}">
                    @error('waktu_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Waktu Selesai (opsional)</label>
                    <input type="time" name="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', $schedule->waktu_selesai) }}">
                    @error('waktu_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi', $schedule->deskripsi) }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

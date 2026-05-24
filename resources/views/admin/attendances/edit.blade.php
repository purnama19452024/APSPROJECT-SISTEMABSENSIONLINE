@extends('layouts.admin')

@section('title', 'Edit Absensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Edit Absensi</h5>
    <a href="{{ route(route_prefix() . '.attendances.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ route(route_prefix() . '.attendances.update', $attendance) }}" id="formAbsensi">
            @csrf @method('PUT')

            <input type="hidden" name="foto_data" id="foto_data">
            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $attendance->latitude) }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $attendance->longitude) }}">

            <div class="row g-3">
                @if (auth()->user()->role !== 'user')
                <div class="col-md-6">
                    <label class="form-label">Karyawan</label>
                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach ($employees as $employee)
                            <option value="{{ $employee->id }}" {{ old('employee_id', $attendance->employee_id) == $employee->id ? 'selected' : '' }}>
                                {{ $employee->nip }} - {{ $employee->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                @else
                    <div class="col-md-6">
                        <label class="form-label">Karyawan</label>
                        <input type="text" class="form-control" value="{{ $attendance->employee->nama_lengkap }}" disabled>
                    </div>
                @endif
                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $attendance->tanggal) }}" required>
                    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jam Masuk</label>
                    <input type="time" name="waktu_masuk" class="form-control @error('waktu_masuk') is-invalid @enderror" value="{{ old('waktu_masuk', $attendance->waktu_masuk) }}">
                    @error('waktu_masuk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jam Keluar</label>
                    <input type="time" name="waktu_keluar" class="form-control @error('waktu_keluar') is-invalid @enderror" value="{{ old('waktu_keluar', $attendance->waktu_keluar) }}">
                    @error('waktu_keluar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" id="statusSelect" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="hadir" {{ old('status', $attendance->status) == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ old('status', $attendance->status) == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('status', $attendance->status) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="cuti" {{ old('status', $attendance->status) == 'cuti' ? 'selected' : '' }}>Cuti</option>
                        <option value="alpha" {{ old('status', $attendance->status) == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                    <div id="statusCameraInfo" class="d-none mt-1">
                        <span class="badge bg-info bg-opacity-10 text-info small">
                            <i class="bi bi-camera-fill"></i> Foto akan dilampirkan
                        </span>
                    </div>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="2">{{ old('keterangan', $attendance->keterangan) }}</textarea>
                    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Absensi</label>
                    <div class="border rounded p-3 text-center" id="fotoContainer">
                        <div id="fotoPreview" class="mb-2 {{ $attendance->foto ? '' : 'd-none' }}">
                            <img id="fotoPreviewImg" class="img-fluid rounded" style="max-height:200px"
                                 src="{{ $attendance->foto ? asset('storage/' . $attendance->foto) : '' }}">
                        </div>
                        <div id="cameraContainer" class="d-none">
                            <video id="video" class="img-fluid rounded" style="max-height:200px" autoplay></video>
                            <canvas id="canvas" class="d-none"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-success btn-sm" id="captureBtn"><i class="bi bi-camera"></i> Ambil Foto</button>
                                <button type="button" class="btn btn-secondary btn-sm d-none" id="retakeBtn"><i class="bi bi-arrow-repeat"></i> Ulang</button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary" id="openCameraBtn">
                            <i class="bi bi-camera"></i> {{ $attendance->foto ? 'Ambil Ulang' : 'Buka Kamera' }}
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lokasi Absensi</label>
                    <div class="border rounded p-3">
                        <div id="lokasiStatus" class="text-muted small mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <span id="lokasiText">
                                @if ($attendance->latitude && $attendance->longitude)
                                    Lokasi: {{ $attendance->latitude }}, {{ $attendance->longitude }}
                                @else
                                    Klik deteksi untuk mendapatkan lokasi
                                @endif
                            </span>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="detectLocationBtn">
                            <i class="bi bi-crosshair"></i> Deteksi Lokasi
                        </button>
                        <div id="lokasiInfo" class="mt-2 small {{ $attendance->latitude ? '' : 'd-none' }}">
                            <span class="text-success"><i class="bi bi-check-circle"></i> Lokasi terdeteksi</span><br>
                            <span id="lokasiDetail" class="text-muted">
                                @if ($attendance->latitude && $attendance->longitude)
                                    {{ $attendance->latitude }}, {{ $attendance->longitude }}
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let stream = null;

document.getElementById('openCameraBtn').addEventListener('click', async function() {
    const container = document.getElementById('cameraContainer');
    const preview = document.getElementById('fotoPreview');
    const btn = this;

    if (stream) {
        stream.getTracks().forEach(t => t.stop());
    }

    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        document.getElementById('video').srcObject = stream;
        container.classList.remove('d-none');
        preview.classList.add('d-none');
        btn.classList.add('d-none');
        document.getElementById('retakeBtn').classList.add('d-none');
        document.getElementById('captureBtn').classList.remove('d-none');
    } catch (err) {
        alert('Tidak dapat mengakses kamera: ' + err.message);
    }
});

document.getElementById('captureBtn').addEventListener('click', function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('fotoPreview');
    const previewImg = document.getElementById('fotoPreviewImg');
    const statusSelect = document.getElementById('statusSelect');
    const statusInfo = document.getElementById('statusCameraInfo');

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);

    const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
    document.getElementById('foto_data').value = dataUrl;
    previewImg.src = dataUrl;
    preview.classList.remove('d-none');
    this.classList.add('d-none');
    document.getElementById('retakeBtn').classList.remove('d-none');

    statusInfo.classList.remove('d-none');

    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    document.getElementById('video').srcObject = null;
    document.getElementById('cameraContainer').classList.add('d-none');
    document.getElementById('openCameraBtn').classList.remove('d-none');
});

document.getElementById('retakeBtn').addEventListener('click', function() {
    document.getElementById('foto_data').value = '';
    document.getElementById('fotoPreview').classList.add('d-none');
    document.getElementById('statusCameraInfo').classList.add('d-none');
    document.getElementById('openCameraBtn').click();
});

document.getElementById('detectLocationBtn').addEventListener('click', function() {
    const statusText = document.getElementById('lokasiText');
    const info = document.getElementById('lokasiInfo');
    const detail = document.getElementById('lokasiDetail');
    const btn = this;

    if (!navigator.geolocation) {
        statusText.textContent = 'Geolokasi tidak didukung browser ini.';
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mendeteksi...';
    statusText.textContent = 'Mendapatkan lokasi...';

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            document.getElementById('latitude').value = pos.coords.latitude;
            document.getElementById('longitude').value = pos.coords.longitude;
            detail.textContent = pos.coords.latitude.toFixed(6) + ', ' + pos.coords.longitude.toFixed(6);
            info.classList.remove('d-none');
            statusText.textContent = 'Lokasi berhasil didapatkan';
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-crosshair"></i> Deteksi Ulang';
        },
        function(err) {
            statusText.textContent = 'Gagal: ' + err.message;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-crosshair"></i> Deteksi Lokasi';
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
});
</script>
@endpush

@extends('layouts.admin')

@section('title', 'Absen Cepat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Absen Cepat</h5>
    <a href="{{ route(route_prefix() . '.dashboard') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($alreadyAbsent)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Anda sudah melakukan absen hari ini ({{ now()->format('d/m/Y') }}).
        <a href="{{ route(route_prefix() . '.attendances.index') }}" class="alert-link">Lihat riwayat absensi</a>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card card-dashboard">
            <div class="card-body">
                <form method="POST" action="{{ route(route_prefix() . '.attendances.quick') }}" id="formQuickAbsen" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="foto_data" id="foto_data">
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap mb-3">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="bi bi-person-badge"></i> {{ $employee->nama_lengkap }}
                        </span>
                        <span class="badge bg-success fs-6 px-3 py-2">
                            <i class="bi bi-clock"></i> {{ now()->format('H:i') }}
                        </span>
                        <span class="badge bg-info fs-6 px-3 py-2">
                            <i class="bi bi-calendar"></i> {{ now()->format('d/m/Y') }}
                        </span>
                    </div>

                    <div id="fotoContainer">
                        <div id="fotoPreview" class="d-none mb-3 text-center">
                            <img id="fotoPreviewImg" class="img-fluid rounded border" style="max-height:260px">
                        </div>
                        <div id="cameraContainer" class="d-none mb-3 text-center">
                            <video id="video" class="img-fluid rounded border" style="max-height:260px;min-height:200px;background:#000" autoplay playsinline></video>
                            <canvas id="canvas" class="d-none"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-success" id="captureBtn"><i class="bi bi-camera"></i> Ambil Foto</button>
                                <button type="button" class="btn btn-secondary d-none" id="retakeBtn"><i class="bi bi-arrow-repeat"></i> Ulang</button>
                            </div>
                        </div>
                        <div id="loadingCamera" class="text-center py-4">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <div class="text-muted small">Mengakses kamera...</div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-lg px-5 w-100 d-none" id="openCameraBtn">
                            <i class="bi bi-camera-fill"></i> Buka Kamera
                        </button>
                    </div>

                    <div class="mt-2 mb-3 small text-center" id="lokasiContainer">
                        <div id="lokasiStatus" class="text-muted mb-1">
                            <i class="bi bi-geo-alt"></i> <span id="lokasiText">Mendeteksi lokasi...</span>
                        </div>
                        <div id="lokasiInfo" class="d-none">
                            <span class="text-success"><i class="bi bi-check-circle"></i> <span id="lokasiDetail" class="text-muted"></span></span>
                        </div>
                    </div>

                    <div id="actionContainer">
                        <button type="submit" class="btn btn-success w-100" id="submitBtn">
                            <i class="bi bi-check-lg"></i> Konfirmasi Absen Hadir
                        </button>
                        <div id="loadingSubmit" class="d-none text-center py-4">
                            <div class="spinner-border text-success mb-2" role="status"></div>
                            <div class="text-success small">Memproses absen...</div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let stream = null;
let cameraTimeout = null;

function showManualBtn() {
    const loading = document.getElementById('loadingCamera');
    const btn = document.getElementById('openCameraBtn');
    loading.classList.add('d-none');
    btn.classList.remove('d-none');
    btn.innerHTML = '<i class="bi bi-camera-fill"></i> Buka Kamera';
}

async function bukaKamera() {
    const container = document.getElementById('cameraContainer');
    const preview = document.getElementById('fotoPreview');
    const btn = document.getElementById('openCameraBtn');
    const loading = document.getElementById('loadingCamera');
    const captureBtn = document.getElementById('captureBtn');
    const retakeBtn = document.getElementById('retakeBtn');

    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    if (cameraTimeout) clearTimeout(cameraTimeout);

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        loading.classList.add('d-none');
        btn.classList.remove('d-none');
        btn.innerHTML = '<i class="bi bi-camera-fill"></i> Kamera tidak didukung browser';
        return;
    }

    cameraTimeout = setTimeout(showManualBtn, 6000);

    try {
        const mediaStream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
        });
        if (cameraTimeout) clearTimeout(cameraTimeout);
        stream = mediaStream;
        document.getElementById('video').srcObject = stream;
        container.classList.remove('d-none');
        preview.classList.add('d-none');
        btn.classList.add('d-none');
        loading.classList.add('d-none');
        retakeBtn.classList.add('d-none');
        captureBtn.classList.remove('d-none');
    } catch (err) {
        if (cameraTimeout) clearTimeout(cameraTimeout);
        showManualBtn();
    }
}

document.getElementById('openCameraBtn').addEventListener('click', bukaKamera);

document.getElementById('captureBtn').addEventListener('click', function() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const preview = document.getElementById('fotoPreview');
    const previewImg = document.getElementById('fotoPreviewImg');

    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    canvas.getContext('2d').drawImage(video, 0, 0);

    const dataUrl = canvas.toDataURL('image/jpeg', 0.7);
    document.getElementById('foto_data').value = dataUrl;
    previewImg.src = dataUrl;
    preview.classList.remove('d-none');
    this.classList.add('d-none');
    document.getElementById('retakeBtn').classList.remove('d-none');

    if (stream) {
        stream.getTracks().forEach(t => t.stop());
        stream = null;
    }
    document.getElementById('video').srcObject = null;
    document.getElementById('cameraContainer').classList.add('d-none');

    document.getElementById('submitBtn').classList.remove('d-none');
    document.getElementById('submitBtn').disabled = false;
    document.getElementById('submitBtn').innerHTML = '<i class="bi bi-check-lg"></i> Konfirmasi Absen Hadir';
});

document.getElementById('retakeBtn').addEventListener('click', function() {
    document.getElementById('foto_data').value = '';
    document.getElementById('fotoPreview').classList.add('d-none');
    document.getElementById('submitBtn').classList.add('d-none');
    bukaKamera();
});

document.getElementById('submitBtn').addEventListener('click', function(e) {
    if (!document.getElementById('foto_data').value) {
        e.preventDefault();
        alert('Silakan ambil foto terlebih dahulu.');
        return;
    }
    document.getElementById('submitBtn').classList.add('d-none');
    document.getElementById('loadingSubmit').classList.remove('d-none');
});

document.addEventListener('DOMContentLoaded', function() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(pos) {
                document.getElementById('latitude').value = pos.coords.latitude;
                document.getElementById('longitude').value = pos.coords.longitude;
                document.getElementById('lokasiInfo').classList.remove('d-none');
                document.getElementById('lokasiDetail').textContent =
                    pos.coords.latitude.toFixed(6) + ', ' + pos.coords.longitude.toFixed(6);
                document.getElementById('lokasiText').textContent = 'Lokasi berhasil didapatkan';
            },
            function() {
                document.getElementById('lokasiText').textContent = 'Lokasi tidak tersedia (absen tetap bisa diproses)';
            },
            { enableHighAccuracy: false, timeout: 5000 }
        );
    } else {
        document.getElementById('lokasiText').textContent = 'Geolokasi tidak didukung';
    }

    @if (!$alreadyAbsent)
        bukaKamera();
    @endif
});
</script>
@endpush

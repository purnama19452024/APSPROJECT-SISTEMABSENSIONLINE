<p align="center">
  <img src="https://img.shields.io/badge/APSPROJECT-SISTEM%20ABSENSI%20ONLINE-blue?style=for-the-badge" alt="APSPROJECT">
</p>

# APSPROJECT — Sistem Absensi Online

Aplikasi absensi online berbasis web dengan fitur lengkap untuk mengelola kehadiran karyawan, jadwal kegiatan, izin/cuti, dan pengumuman secara real-time.

## Fitur Utama

### 👥 Manajemen Pengguna
- Multi-level role: **Admin**, **Karyawan (Supervisor)**, **User**
- Manajemen akun dan profil pengguna
- Autentikasi login & register

### 📋 Absensi
- Absensi harian dengan **foto** dari kamera (real-time via browser)
- Deteksi **lokasi GPS** otomatis
- Status kehadiran: Hadir, Izin, Sakit, Cuti, Alpha
- Deteksi keterlambatan otomatis (> 08:00)
- **Absen Cepat**: satu klik, kamera buka otomatis, langsung record
- Filter absensi berdasarkan tanggal dan status

### 📅 Jadwal & Kegiatan
- Admin membuat jadwal (Shift, Meeting, Training, Event, Libur)
- Tampilan dengan **warna kustom** per jadwal
- Fitur **Ikuti Kegiatan**: user bisa konfirmasi partisipasi
- Notifikasi otomatis ke admin saat user mengikuti kegiatan

### 📄 Izin / Cuti
- Pengajuan izin dan cuti online
- Approval flow untuk admin/karyawan

### 📊 Laporan & Riwayat
- Riwayat absensi lengkap
- Laporan kehadiran dengan filter
- Pagination dan pencarian

### 🖥️ Tampilan & UX
- **Sidebar navigasi** yang responsif
- Dashboard per role (Admin / Karyawan / User)
- Notifikasi suara dan auto-dismiss setelah 5 detik
- UI modern dengan Bootstrap 5 + Bootstrap Icons
- Desain mobile-friendly

## Teknologi

| Tech | Keterangan |
|---|---|
| **Backend** | Laravel 12 (PHP 8.x) |
| **Database** | MySQL |
| **Frontend** | Bootstrap 5.3, Bootstrap Icons |
| **Auth** | Laravel built-in authentication |
| **Storage** | Laravel Storage (foto absensi) |
| **Notifikasi** | Database notifications (Laravel) |

## Struktur Role

| Role | Akses |
|---|---|
| **Admin** | Full akses: kelola karyawan, absensi, jadwal, izin, users, laporan, pengaturan |
| **Karyawan (Supervisor)** | Lihat & kelola data, tapi tidak bisa akses pengaturan sistem |
| **User** | Hanya data sendiri: absensi pribadi, jadwal, izin/cuti |

## Persyaratan Sistem

- PHP 8.1+
- Composer
- MySQL / MariaDB
- Node.js & NPM (untuk asset build)
- Browser modern dengan dukungan WebRTC (kamera) & Geolocation

## Instalasi

```bash
# Clone repositori
git clone https://github.com/purnama19452024/APSPROJECT-SISTEMABSENSIONLINE.git

# Masuk ke direktori
cd APSPROJECT-SISTEMABSENSIONLINE

# Install dependencies PHP
composer install

# Copy environment
cp .env.example .env

# Generate key
php artisan key:generate

# Konfigurasi database di .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)

# Migrasi database
php artisan migrate

# Buat storage link
php artisan storage:link

# Install & build asset (opsional)
npm install && npm run build

# Jalankan server
php artisan serve
```

## Login Default (Seeder)

Setelah menjalankan `php artisan migrate --seed`:

| Role | Email | Password |
|---|---|---|
| Admin | admin@apsproject.test | password |
| Karyawan | karyawan@apsproject.test | password |
| User | user@apsproject.test | password |

## Lisensi

MIT License — dikembangkan oleh **APSPROJECT**.

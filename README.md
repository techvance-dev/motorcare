# MotorCare

Aplikasi Web Monitoring Perawatan Sepeda Motor dengan Pengingat Jadwal Servis Berbasis Kilometer.

Stack: PHP 8.0+ Native (MVC-lite), MySQL/MariaDB (PDO), Bootstrap 5, Apache (XAMPP).

## Fitur (v1)
- Registrasi, login, profil, ganti kata sandi
- Banyak kendaraan per akun (arsip, bukan hapus permanen)
- Update kilometer + riwayat odometer (koreksi wajib beralasan)
- Jenis perawatan bawaan + buatan sendiri; interval km/bulan **per kendaraan**
- Catat servis (satu catatan = satu jenis); odometer ikut naik bila km servis lebih besar
- Dashboard status: Aman / Mendekati jadwal / Terlambat / Belum ada riwayat (pengingat di dalam aplikasi)
- Laporan riwayat per kendaraan, filter tanggal, ringkasan, cetak

## Instalasi lokal
1. Salin `.env.example` menjadi `.env` lalu isi `DB_PASSWORD` bila perlu (`.env` tidak ikut Git).
2. Pastikan database `motorcare` sudah ada (phpMyAdmin).
3. Pasang tabel: impor `database/motorcare_full.sql` (sudah termasuk CREATE DATABASE) atau `database/schema.sql` ke database yang sudah ada; atau `php database/install.php`.
4. Aktifkan `mod_rewrite` Apache; VirtualHost mengarah ke folder `public` (`http://motorcare.local`).
5. Buka `http://motorcare.local` → Daftar → tambah kendaraan.

## Struktur
app/Core (Router, View, Database, Auth, Controller, Validator) · app/Controllers · app/Models ·
app/Services (ReminderService, OdometerService) · app/Views · routes/web.php · database/ · public/

## Catatan
- Atribut tabel adalah rancangan implementasi; cocokkan dengan Data Dictionary/ERD final.
- Ambang "mendekati jadwal" ada di `config/app.php` (`reminder`).
- PHP 8.0 sudah tidak didukung untuk produksi; upgrade sebelum deployment publik.

## Akun demo (development)
Saat `APP_ENV=development`, halaman login menampilkan tabel akun demo (`config/demo_accounts.php`) dan membuatnya otomatis bila belum ada. Ubah `APP_ENV=production` di server publik agar tabel hilang.

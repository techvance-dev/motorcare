# MotorCare

Aplikasi Web Monitoring Perawatan Sepeda Motor dengan Pengingat Jadwal Servis Berbasis Kilometer.

Stack: PHP 8.0+ Native (MVC-lite), MySQL/MariaDB (PDO), Bootstrap 5, Apache (XAMPP).

## Fitur (v1)
- Registrasi, login, profil, ganti kata sandi
- Dashboard ringkas dengan status perawatan dan langkah berikutnya
- Ringkasan kendaraan, akses cepat untuk servis dan interval, serta arsip (bukan hapus permanen)
- Update kilometer + riwayat odometer (koreksi wajib beralasan)
- Jenis perawatan bawaan + buatan sendiri; interval acuan dapat disesuaikan **per kendaraan**
- Catat servis (satu catatan = satu jenis); odometer ikut naik bila km servis lebih besar
- Dashboard status: Aman / Mendekati jadwal / Terlambat / Belum ada riwayat
- Laporan ringkasan servis dan biaya, tren biaya enam bulan, filter tanggal, dan cetak
- Tampilan responsif untuk desktop dan ponsel

## Tampilan aplikasi
Screenshot menggunakan akun demo; detail identitas kendaraan disamarkan.

| Dashboard | Kendaraan |
| --- | --- |
| ![Dashboard MotorCare](docs/screenshots/dashboard.png) | ![Daftar kendaraan MotorCare](docs/screenshots/vehicles.png) |

| Jenis perawatan | Laporan |
| --- | --- |
| ![Jenis perawatan MotorCare](docs/screenshots/maintenance-types.png) | ![Laporan MotorCare](docs/screenshots/reports.png) |

## Menjalankan lokal (Windows/XAMPP)
1. Clone repository ke folder web XAMPP, misalnya `C:\xampp\htdocs\motorcare`.
2. Salin `.env.example` menjadi `.env`; sesuaikan konfigurasi database jika perlu. File `.env` tidak ikut Git.
3. Jalankan MySQL dari XAMPP. Buat database dengan mengimpor `database/motorcare_full.sql` melalui phpMyAdmin (file ini membuat database `motorcare`), atau buat database tersebut lalu impor `database/schema.sql`. Alternatifnya, jalankan `php database/install.php` setelah database dibuat.
4. Jalankan Apache dari XAMPP, aktifkan `mod_rewrite`, dan arahkan VirtualHost ke folder `public`. Pastikan `motorcare.local` diarahkan ke `127.0.0.1`.
5. Buka `http://motorcare.local`, daftar akun, lalu tambahkan kendaraan.

## Struktur
app/Core (Router, View, Database, Auth, Controller, Validator) · app/Controllers · app/Models ·
app/Services (ReminderService, OdometerService) · app/Views · routes/web.php · database/ · public/

## Database dan data pribadi
- File SQL di `database/` berisi struktur tabel dan jenis perawatan bawaan untuk memasang aplikasi.
- Akun, kendaraan, catatan servis, dan data MySQL lokal tidak ikut di-push ke GitHub.
- Jangan commit `.env` atau ekspor database yang berisi data pribadi.

## Catatan
- Atribut tabel adalah rancangan implementasi; cocokkan dengan Data Dictionary/ERD final.
- Ambang "mendekati jadwal" ada di `config/app.php` (`reminder`).
- PHP 8.0 sudah tidak didukung untuk produksi; upgrade sebelum deployment publik.

## Akun demo (development)
Saat `APP_ENV=development`, halaman login menampilkan tabel akun demo (`config/demo_accounts.php`) dan membuatnya otomatis bila belum ada. Ubah `APP_ENV=production` di server publik agar tabel hilang.

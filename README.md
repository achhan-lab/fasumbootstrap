# SIFASUM - Sistem Informasi Pelaporan Fasilitas Umum

SIFASUM adalah aplikasi Laravel untuk pelaporan kondisi fasilitas umum. Aplikasi ini menyediakan:

- Auth dua peran: `pelapor` dan `admin`
- Dashboard pelapor untuk melihat ringkasan laporan pribadi
- CRUD laporan dengan lokasi dan foto
- Panel admin untuk laporan, pengguna, grafik, dan pengaturan
- Komentar pada setiap laporan untuk komunikasi admin-pelapor

## Struktur Proyek

- `app/Models/Pengguna.php` - model pengguna utama
- `app/Models/Laporan.php` - model laporan, relasi, dan helper status
- `app/Http/Controllers/Auth/OtentifikasiPelaporController.php` - login/register pelapor
- `app/Http/Controllers/Auth/OtentifikasiAdminController.php` - login/logout/admin profile
- `app/Http/Controllers/LaporanPelaporController.php` - operasi laporan pelapor dan foto
- `app/Http/Controllers/Admin/LaporanAdminController.php` - admin dashboard, laporan, peta, grafik
- `app/Http/Controllers/KomentarController.php` - menyimpan komentar laporan
- `app/Http/Controllers/DashboardPelaporController.php` - halaman utama pelapor
- `app/Http/Middleware/PastikanRoleAdmin.php` - proteksi akses admin
- `routes/web.php` - semua route web utama
- `routes/api.php` - API publik laporan
- `resources/views/partials/admin-head.blade.php` - gaya dan layout admin
- `resources/views/partials/admin-sidebar.blade.php` - sidebar admin dan modal konfirmasi
- `resources/views/home.blade.php` - dashboard pelapor
- `PROJECT_OVERVIEW.md` - dokumentasi arsitektur proyek

## Setup

1. Salin file environment:
   ```bash
   cp .env.example .env
   ```
2. Install dependensi:
   ```bash
   composer install
   ```
3. Generate key aplikasi:
   ```bash
   php artisan key:generate
   ```
4. Sesuaikan konfigurasi database di `.env`
5. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server:
   ```bash
   php artisan serve
   ```

## Akses dan Route Penting

### Pelapor
- Register / login: `/pelapor/register`, `/pelapor/login`
- Dashboard: `/home`
- Buat laporan: `/lapor/create`
- Lihat laporan: `/lapor/{laporan}`

### Admin
- Login: `/admin/auth/login`
- Dashboard: `/admin/dashboard`
- Daftar laporan: `/admin/laporan`
- Peta laporan: `/admin/laporan/maps`
- Grafik laporan: `/admin/charts`
- Manajemen pengguna: `/admin/users`

### API Publik
- `GET /api/laporan`

## Mekanisme Otentikasi & Hak Akses

- Guard `pelapor` untuk sesi pelapor
- Guard `admin` untuk sesi admin
- Middleware `admin.role` memastikan admin punya role `admin`
- Policy `KebijakanLaporan` mengatur:
  - Admin bisa akses semua laporan
  - Pelapor hanya bisa akses sendiri
  - Hanya admin yang dapat mengubah status

## Perbaikan UX Terbaru

- Modal konfirmasi hapus menggantikan `confirm()` native
- Toast sukses pelapor ditempatkan di pojok kanan atas
- Kontras sidebar admin ditingkatkan
- Mobile sidebar menutup dengan overlay yang benar

## Catatan Pengembangan

- `routes/web.php` masih memiliki route CRUD legacy berbasis closure
- `list_user` dan `list_kategori` belum sepenuhnya disesuaikan dengan pola admin modern
- Role `admin` dan `pelapor` berada dalam tabel `pengguna`
- Pastikan `public/storage` ter-link jika foto harus diakses langsung

## Dokumentasi Tambahan

- Baca `PROJECT_OVERVIEW.md` untuk penjelasan arsitektur yang lebih lengkap
- Lihat `resources/views/partials` untuk layout dan shared component admin
- Lihat `app/Policies` untuk aturan akses

## Lisensi

Proyek ini dibangun dengan Laravel dan memakai lisensi MIT.

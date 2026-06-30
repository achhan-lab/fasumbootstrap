# SIFASUM Project Overview

## 1. Project Purpose

SIFASUM adalah aplikasi Laravel untuk pelaporan fasilitas umum. Pengguna dapat membuat laporan kerusakan lengkap dengan deskripsi, koordinat latitude/longitude, dan foto. Admin dapat melihat, memantau, dan mengubah status laporan.

Aplikasi mengimplementasikan:
- Dua jenis pengguna: `admin` dan `pelapor`
- Dashboard pelapor untuk melihat laporan sendiri
- Panel admin untuk manajemen laporan, pengguna, grafik, dan pengaturan
- Sistem komentar untuk laporan

## 2. Data Model Utama

- `Pengguna` (`app/Models/Pengguna.php`)
  - Tabel: `pengguna`
  - Kolom utama: `nama`, `username`, `password`, `role`, `kontak`
  - Relasi: `laporans`, `komentar`

- `Laporan` (`app/Models/Laporan.php`)
  - Tabel: `laporan`
  - Kolom utama: `id_pengguna`, `id_kategori`, `deskripsi`, `lokasi_lat`, `lokasi_lng`, `status`, `catatan_admin`
  - Relasi: `pengguna`, `kategori`, `fotos`, `komentar`
  - Helper: `getStatusStats()` untuk ringkasan status laporan

- `KategoriFasum`
  - Mengelompokkan jenis fasilitas umum untuk laporan

- `Foto`
  - Menyimpan jalur foto yang diunggah untuk laporan

- `Komentar`
  - Mengikat komentar ke laporan dan pengguna

## 3. Arsitektur Otentikasi & Otorisasi

Aplikasi menggunakan dua guard Laravel:
- `auth:pelapor` untuk sesi pelapor
- `auth:admin` untuk sesi admin

Middleware penting:
- `admin.role` (`app/Http/Middleware/PastikanRoleAdmin.php`)
  - Memastikan akun admin benar-benar memiliki role `admin`
  - Menolak akses admin jika tidak sesuai

Policies:
- `app/Policies/KebijakanLaporan.php`
  - Admin dapat melihat, mengubah, dan menghapus semua laporan
  - Pelapor hanya bisa mengakses laporan miliknya sendiri
  - Hanya admin yang dapat mengubah status laporan

- `app/Policies/KebijakanPengguna.php`
  - Mengatur izin CRUD untuk entitas pengguna (admin)

## 4. Struktur Routing Utama

File: `routes/web.php`

Route dibagi menjadi beberapa kelompok:
- Public dan legacy CRUD route closure
  - `/`, `/listUser`, `/listKategori`, `/user/*`, `/kategori/*`
- Authentication pelapor
  - Prefix `pelapor` untuk register/login/logout pelapor
- Authentication admin
  - Prefix `admin/auth` untuk login/logout admin
- Admin protected
  - Prefix `admin`, middleware `auth:admin` dan `admin.role`
  - Contoh: `admin/dashboard`, `admin/laporan`, `admin/users`
- Pelapor protected
  - `home`, `lapor/*`, profil pelapor

API publik:
- `routes/api.php`
  - `GET /api/laporan` untuk mengambil laporan

## 5. Controller Utama dan Tanggung Jawab

- `App\Http\Controllers\Auth\OtentifikasiPelaporController`
  - Register login pelapor
  - Menangani login, register, logout pelapor
  - Membatasi login dengan `throttle`

- `App\Http\Controllers\Auth\OtentifikasiAdminController`
  - Login, logout admin
  - Periksa role admin saat login
  - Edit profil admin

- `App\Http\Controllers\LaporanPelaporController`
  - Form buat laporan
  - Simpan laporan pelapor
  - Upload dan hapus foto laporan
  - Hapus laporan milik pelapor
  - Validasi koordinat di dalam bounding box Indonesia

- `App\Http\Controllers\Admin\LaporanAdminController`
  - Daftar laporan admin
  - Tampilan detail laporan
  - Peta laporan
  - Dashboard admin
  - Grafik laporan
  - Update status laporan

- `App\Http\Controllers\DashboardPelaporController`
  - Menampilkan ringkasan dashboard pelapor
  - Menampilkan laporan terbaru milik pelapor

- `App\Http\Controllers\KomentarController`
  - Menyimpan komentar untuk laporan
  - Mengarahkan ulang berdasarkan route admin atau pelapor

- `App\Http\Controllers\Admin\PenggunaAdminController`
  - Manajemen pengguna admin dan pelapor
  - Termasuk pembuatan dan penghapusan akun

- `App\Http\Controllers\Admin\PengaturanController`
  - Halaman pengaturan dan backup data

## 6. View & Layout Utama

- `resources/views/home.blade.php`
  - Dashboard pelapor
  - Menampilkan toast `session('success')` di kanan atas
  - Auto dismiss toast setelah 3,5 detik
  - Menyajikan statistik status laporan dan daftar laporan terbaru

- `resources/views/partials/admin-head.blade.php`
  - CSS global untuk layout admin
  - Variabel warna dan styling sidebar/navbar
  - Menyediakan gaya responsive untuk sidebar collapse dan mobile

- `resources/views/partials/admin-sidebar.blade.php`
  - Sidebar admin dengan item navigasi
  - Toggle collapse untuk desktop
  - Overlay mobile untuk menutup sidebar
  - Modal konfirmasi tindakan `confirm-action-modal`
  - JavaScript kecil untuk:
    - sidebar toggle
    - sidebar mobile overlay
    - popup konfirmasi submit form

- `resources/views/admin/users/index.blade.php`
  - Daftar pengguna admin
  - Tombol hapus menggunakan form `confirm-action-form`
  - Hapus menggunakan modal konfirmasi daripada `confirm()` native

## 7. Perbaikan UX yang Sudah Diterapkan

Perubahan penting yang telah dilakukan:
- Hapus konfirmasi inline `onsubmit="return confirm(...)"`
  - Diganti dengan modal konfirmasi reusable di `partials/admin-sidebar.blade.php`
- Toast sukses pelapor dipindah ke pojok kanan atas
  - Lebih bagus untuk notifikasi non-blocking
  - Menyimpan auto dismiss + opsi menutup manual
- Kontras sidebar admin ditingkatkan
  - Hover dan active state sekarang lebih jelas
- Mobile sidebar interaction diperbaiki
  - Overlay mobile bekerja untuk tutup sidebar
  - Sidebar desktop collapsed tidak memengaruhi mobile tampilan

## 8. Catatan Teknik dan Kelemahan yang Perlu Diperhatikan

- File route closure di `routes/web.php` menampung beberapa route CRUD legacy.
  - Ini membuat struktur routing tidak konsisten dengan controller-based admin/pelapor routes.
- `list_user` dan `list_kategori` masih menggunakan konfirmasi `confirm()` pada saat ini.
- Role `admin` dan `pelapor` disimpan di tabel `pengguna`, sementara guard mengarah ke tabel yang sama.
- Pastikan `storage/app/public` sudah ter-link ke `public/storage` jika foto ingin diakses.
- Policy `KebijakanLaporan` menggunakan `Pengguna` model secara umum, jadi pemanggilan kebijakan dapat berlaku untuk kedua guard.

## 9. Bagaimana Memulai

1. Salin `.env.example` ke `.env`
2. Jalankan `composer install`
3. Jalankan `php artisan key:generate`
4. Siapkan database dan migrasi: `php artisan migrate`
5. Jalankan server lokal: `php artisan serve`

## 10. Rekomendasi Selanjutnya

- Konsolidasi route legacy ke controller terpisah
- Standarisasi view admin/pelapor dengan layout Blade
- Tambahkan unit test untuk otentikasi dan policy
- Perkuat upload foto dengan validasi tambahan dan error handling
- Periksa kembali akses role khusus jika sistem perlu lebih dari sekadar `admin` dan `pelapor`

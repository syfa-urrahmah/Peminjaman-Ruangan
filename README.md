# Sistem Peminjaman Ruang/Lab Kampus

Aplikasi web berbasis Laravel untuk mengelola peminjaman ruangan dan laboratorium kampus. Mahasiswa dan dosen dapat melihat katalog ruangan dan mengajukan peminjaman, sedangkan admin mengelola data ruangan serta menyetujui atau menolak pengajuan.

Project Akhir Praktikum Laravel, Program Studi Teknologi Informasi, UIN Ar-Raniry Banda Aceh.

## Fitur
- Login dan logout dengan peran admin dan mahasiswa/dosen
- CRUD ruangan dan kategori ruangan, termasuk upload foto
- Katalog ruangan dalam tampilan kartu
- Pengajuan peminjaman dengan validasi jadwal bentrok
- Riwayat peminjaman dan pembatalan pengajuan
- Persetujuan atau penolakan oleh admin disertai catatan
- Dashboard ringkasan sesuai peran pengguna

## Teknologi
Laravel, Laravel Breeze (Blade), Tailwind CSS, MySQL. Arsitektur MVC.

## Struktur Database
Tabel: `users`, `kategori_ruangan`, `ruangan`, `peminjaman`.
Relasi: satu kategori memiliki banyak ruangan; satu ruangan dan satu pengguna masing-masing memiliki banyak peminjaman.

## Cara Menjalankan
1. Clone repo
   ```
   git clone https://github.com/syfa-urrahmah/Peminjaman-Ruangan.git
   cd Peminjaman-Ruangan
   ```
2. Pasang dependensi
   ```
   composer install
   npm install
   ```
3. Salin file environment dan buat key
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database `peminjaman_ruang` di MySQL, lalu atur `.env`
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=peminjaman_ruang
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migrasi, seeder, dan link storage
   ```
   php artisan migrate --seed
   php artisan storage:link
   ```
6. Build tampilan dan jalankan aplikasi
   ```
   npm run build
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`

## Akun Demo
| Peran | Email | Password |
|---|---|---|
| Admin | admin@kampus.test | password |
| Mahasiswa | mahasiswa@kampus.test | password |
| Dosen | dosen@kampus.test | password |

## Anggota Kelompok
| Nama | Bagian |
|---|---|
| Syfa Urrahmah | Setup, autentikasi, middleware, navbar, persetujuan, dashboard, seeder, dokumentasi |
| (nama Anggota 2) | Master data ruangan dan kategori |
| Dara | Peminjaman |
| (nama Anggota 4) | Presentasi (PPT) |
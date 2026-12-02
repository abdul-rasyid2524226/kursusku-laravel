# KursusKu — Project Laravel

Repository praktikum **Pemrograman Web III / Bahasa Pemrograman III** milik Abdul Rasyid.

## Identitas
- Nama: Abdul Rasyid
- NIM: 2524226
- Program Studi: Pendidikan Teknologi Informasi dan Komunikasi (PTIK)
- Project: KursusKu — aplikasi pengelolaan kursus dan pendaftaran peserta

## Tujuan
Project ini dikembangkan bertahap untuk mempraktikkan Laravel MVC, Blade, database MySQL, Eloquent ORM, validasi, CRUD, relasi antartabel, pencarian, filter, pagination, Ajax, dan pengujian.

## Target Teknologi
- PHP 8.3+
- Laravel 12
- MySQL / MariaDB
- Composer
- Node.js dan NPM
- Bootstrap, Vite, dan JavaScript

> Versi dan kebutuhan akhir harus mengikuti `composer.json` serta konfigurasi aplikasi yang benar-benar digunakan.

## Rencana Fitur
1. Halaman beranda dan struktur MVC.
2. Layout Blade dan navigasi responsif.
3. Daftar, tambah, detail, ubah, dan hapus kursus.
4. Validasi data kursus.
5. Data peserta dan pendaftaran kursus.
6. Relasi Course–Participant–Enrollment.
7. Search, filter status, dan pagination.
8. Endpoint ketersediaan kursus dan peningkatan Ajax.
9. Feature test dan dokumentasi pengujian.

## Instalasi (setelah source Laravel tersedia)
```bash
composer install
```
Salin `.env.example` menjadi `.env`, atur koneksi database lokal, lalu jalankan:
```bash
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Jangan mengunggah file `.env`, password, API key, folder `vendor/`, atau `node_modules/` ke repository.

## Evidence Praktikum
Bukti pengerjaan disimpan per pertemuan di folder [evidence](evidence/). Screenshot harus berasal dari aplikasi dan komputer yang benar-benar digunakan, bukan gambar contoh atau hasil rekayasa. Daftar tangkapan layar ada di [evidence/README.md](evidence/README.md).

## Status
Repository ini sedang disiapkan. Fitur dan pengujian hanya akan ditandai selesai setelah source code dijalankan dan diverifikasi secara nyata.

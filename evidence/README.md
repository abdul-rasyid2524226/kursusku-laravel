# Panduan Evidence Praktikum KursusKu

Simpan screenshot asli di subfolder sesuai pertemuan. Gunakan PNG/JPG, nama file berurutan, dan pastikan URL aplikasi, hasil, atau terminal terbaca.

## Daftar tangkapan layar yang perlu dibuat

### Pertemuan 7 — Laravel MVC
- `week-07/01-versi-php-composer.png`: terminal menampilkan versi PHP dan Composer.
- `week-07/02-homepage.png`: halaman utama KursusKu berjalan.
- `week-07/03-route-list.png`: hasil `php artisan route:list`.
- `week-07/04-responsive-mobile.png`: tampilan responsif pada ukuran mobile.
- `week-07/05-git-log.png`: `git log --oneline -5`.
- Diagram alur request dan refleksi singkat.

### Pertemuan 9 — Blade, Bootstrap, Ajax, Form
- `week-09/01-home-navbar.png`: beranda dengan navbar.
- `week-09/02-form-pendaftaran.png`: form pendaftaran.
- `week-09/03-availability.png`: sisa kuota setelah memilih kursus.
- `week-09/04-network-json.png`: DevTools Network dan response JSON.
- Test matrix minimal 10 skenario.

### Pertemuan 10 — MySQL, Migration, Create/Read
- `week-10/01-database.png`: database kursus pada phpMyAdmin/DB client.
- `week-10/02-struktur-courses.png`: kolom tabel courses.
- `week-10/03-form-create.png`: form tambah kursus.
- `week-10/04-daftar-kursus.png`: daftar minimal 8 data.
- `week-10/05-validasi.png`: validasi input gagal.
- Test case minimal 8 skenario dengan expected, actual, status.

### Pertemuan 11 — CRUD dan Form Request
- `week-11/01-route-list.png`: route CRUD.
- `week-11/02-detail-kursus.png`: halaman detail.
- `week-11/03-edit-kursus.png`: halaman edit.
- `week-11/04-kode-duplikat.png`: validasi kode unik.
- `week-11/05-kuota-501.png`: validasi batas kuota.
- `week-11/06-update-berhasil.png`: hasil update.
- `week-11/07-delete-berhasil.png`: hasil hapus.
- Test matrix minimal 12 skenario.

### Pertemuan 12 — Relasi Database
- `week-12/01-erd.png`: ERD Course, Participant, Enrollment.
- `week-12/02-migration.png`: migration berhasil.
- `week-12/03-foreign-key.png`: foreign key dan composite unique.
- `week-12/04-form-enrollment.png`: form pendaftaran peserta.
- `week-12/05-duplicate-enrollment.png`: penolakan pendaftaran ganda.
- `week-12/06-enrollment-report.png`: laporan relasional.
- `week-12/07-cascade-delete.png`: bukti uji cascade pada data dummy.

### Pertemuan 13 — Search, Filter, Pagination
- `week-13/01-course-normal.png`: daftar kursus normal.
- `week-13/02-search-result.png`: hasil pencarian.
- `week-13/03-filter-status.png`: filter status.
- `week-13/04-empty-state.png`: pencarian tanpa hasil.
- `week-13/05-pagination-query.png`: halaman 2 dengan query tetap di URL.
- `week-13/06-no-javascript.png`: pencarian GET saat JavaScript dinonaktifkan.
- `week-13/07-automated-test.png`: hasil `php artisan test`.
- Draft artikel dan test matrix.

## Aturan penting
1. Ambil screenshot sendiri setelah fitur benar-benar berjalan.
2. Jangan membuat screenshot palsu atau mengubah hasil test.
3. Jangan tampilkan password, token, isi `.env`, atau data pribadi.
4. Jika fitur belum dibuat, biarkan checklist belum tercentang dan tulis kendalanya.
5. Sertakan file `test-matrix.md` atau `reflection.md` bila diminta dosen.

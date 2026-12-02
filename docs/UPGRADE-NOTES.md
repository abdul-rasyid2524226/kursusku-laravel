# Catatan Integrasi Project

- Project menggunakan Laravel 12 dan PHP ^8.3 sesuai composer.json.
- Database utama adalah MySQL.
- Status Course: draft, open, closed.
- Enrollment hanya menawarkan Course dengan status open.
- Pendaftaran ganda dicegah melalui validasi aplikasi dan unique constraint database.
- Form pencarian menggunakan GET agar tetap dapat dipakai tanpa JavaScript.
- Ajax merupakan peningkatan interaksi; response tetap berasal dari route Laravel.

Catat perubahan desain atau keputusan teknis baru di bagian ini agar mudah ditelusuri.

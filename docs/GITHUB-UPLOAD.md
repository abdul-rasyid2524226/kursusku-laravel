# Panduan Menjalankan dan Mengunggah KursusKu

Persiapan: PHP 8.3+, Composer, Node.js/NPM, Git, dan MySQL.

1. Clone repository ini.
2. Jalankan composer install.
3. Salin .env.example menjadi .env.
4. Buat database kursusku dan sesuaikan DB_* pada .env.
5. Jalankan php artisan key:generate.
6. Jalankan php artisan migrate --seed.
7. Jalankan npm install lalu npm run dev.
8. Jalankan php artisan serve dan buka URL lokal yang ditampilkan.

Setelah perubahan diuji, periksa git status dan git diff, jalankan php artisan test, commit perubahan, lalu push ke branch main.

Jangan commit .env, password, token, vendor/, atau node_modules/.

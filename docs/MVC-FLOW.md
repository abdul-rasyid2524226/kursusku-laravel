# Alur MVC KursusKu

1. Browser meminta GET /.
2. routes/web.php mencocokkan route bernama home.
3. HomeController@index mengambil ringkasan data melalui model Eloquent.
4. Controller mengirim variabel statistik dan daftar kursus ke Blade.
5. resources/views/home.blade.php menggunakan layouts/app.blade.php.
6. Blade menghasilkan HTML yang dikirim kembali ke browser.

Alur umum: Browser → Route → Controller → Form Request/Validation → Eloquent Model → MySQL → Blade atau JSON → Browser.

Route menentukan URL, controller mengatur alur, Form Request memvalidasi input, model merepresentasikan data dan relasi, migration membentuk database, seeder menyiapkan data latihan, dan Blade membentuk tampilan.

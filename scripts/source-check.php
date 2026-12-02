<?php

$required = [
    'routes/web.php',
    'app/Http/Controllers/HomeController.php',
    'app/Http/Controllers/CourseController.php',
    'app/Models/Course.php',
    'database/seeders/DatabaseSeeder.php',
    'resources/views/home.blade.php',
    'resources/views/layouts/app.blade.php',
    'resources/views/courses/index.blade.php',
    'tests/Feature/CourseCrudTest.php',
];

$missing = [];

foreach ($required as $file) {
    if (! is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . $file)) {
        $missing[] = $file;
    }
}

if ($missing !== []) {
    fwrite(STDERR, "File project belum lengkap:\n- " . implode("\n- ", $missing) . "\n");
    exit(1);
}

echo "Pemeriksaan struktur source selesai. Semua file wajib ditemukan.\n";
echo "Catatan: script ini hanya memeriksa keberadaan file, bukan menjalankan test aplikasi.\n";

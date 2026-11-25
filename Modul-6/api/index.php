<?php

// Di Vercel, satu-satunya folder yang bisa ditulis adalah /tmp.
// Siapkan folder penyimpanan sementara untuk view, cache, dan log.
foreach (['framework/views', 'framework/cache', 'framework/sessions', 'logs'] as $dir) {
    if (!is_dir("/tmp/storage/$dir")) {
        mkdir("/tmp/storage/$dir", 0777, true);
    }
}

// Arahkan jalur yang biasanya menulis ke folder proyek menjadi ke /tmp.
$paths = [
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'APP_CONFIG_CACHE'   => '/tmp/config.php',
    'APP_EVENTS_CACHE'   => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE'   => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'LOG_CHANNEL'        => 'stderr',
];

foreach ($paths as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

// Teruskan semua permintaan ke pintu masuk Laravel.
require __DIR__ . '/../public/index.php';

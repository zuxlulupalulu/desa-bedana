<?php

$uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

$filePath = __DIR__ . $uriPath;

if ($uriPath !== '/' && is_file($filePath)) {
    return false;
}

$routes = [
    '/' => 'index',
    '/index.php' => 'index',
    '/profil.php' => 'profil',
    '/berita.php' => 'berita',
    '/potensi.php' => 'potensi',
    '/kontak.php' => 'kontak'
];

$page = $_GET['page'] ?? ($routes[$uriPath] ?? null);

$allowedPages = [
    'index',
    'profil',
    'berita',
    'potensi',
    'kontak'
];

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
    exit;
}

require __DIR__ . '/pages/' . $page . '.php';
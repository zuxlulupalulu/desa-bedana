<?php

$routes = [
    'index',
    'profil',
    'berita',
    'potensi',
    'kontak'
];

$page = $_GET['page'] ?? 'index';

if (!in_array($page, $routes, true)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

require __DIR__ . '/../pages/' . $page . '.php';
<?php
$allowedPages = ['index', 'profil', 'berita', 'potensi', 'kontak'];
$page = $_GET['page'] ?? 'index';

if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
    exit;
}

require __DIR__ . '/../pages/' . $page . '.php';

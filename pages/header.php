
<?php
$halaman = ($_GET['page'] ?? 'index') . '.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Bedana- Website Resmi Desa</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header class="header">
    <div class="navbar">

        <div class="logo">
            <div class="logo-icon">🏡</div>
            <div>
                <h2>Desa Bedana</h2>
                <p>Kec. Kalibening, Kab. Banjarnegara</p>
            </div>
        </div>

        <?php
$halaman = basename(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if ($halaman === '' || $halaman === '/') {
    $halaman = 'index.php';
}
?>

<nav id="menu">
    <a href="/" class="<?= $halaman == 'index.php' ? 'active' : '' ?>">
        Beranda
    </a>

    <a href="/profil.php" class="<?= $halaman == 'profil.php' ? 'active' : '' ?>">
        Profil
    </a>

    <a href="/berita.php" class="<?= $halaman == 'berita.php' ? 'active' : '' ?>">
        Berita
    </a>

    <a href="/potensi.php" class="<?= $halaman == 'potensi.php' ? 'active' : '' ?>">
        Potensi Desa
    </a>

    <a href="/kontak.php" class="<?= $halaman == 'kontak.php' ? 'active' : '' ?>">
        Kontak
    </a>
</nav>

        <button class="menu-toggle" onclick="toggleMenu()">☰</button>

    </div>
</header>

<main>

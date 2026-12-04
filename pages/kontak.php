
<?php
require __DIR__ . '/header.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $isi = trim($_POST["pesan"] ?? "");

    if ($nama !== "" && $email !== "" && $isi !== ""
        && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Formulir berhasil divalidasi. Pengiriman pesan belum dikonfigurasi.";
    } else {
        $pesan = "Mohon isi semua data dengan benar.";
    }
}
?>

<section class="page-banner contact-banner">
    <h1>Kontak Kami</h1>
    <p>Hubungi Pemerintah Desa Bedana</p>
</section>

<section class="contact-section">

    <div class="contact-info">
        <h2>Informasi Kontak</h2>

        <div class="contact-item">
            <span>📍</span>
            <div>
                <h3>Alamat</h3>
                <p>Desa Bedana, Kecamatan Kalibening,
                Kabupaten Banjarnegara</p>
            </div>
        </div>

        <div class="contact-item">
            <span>📞</span>
            <div>
                <h3>Telepon</h3>
                <p>0987657788823</p>
            </div>
        </div>

        <div class="contact-item">
            <span>✉️</span>
            <div>
                <h3>Email</h3>
                <p>desabedanamaju.01@gmail.com.</p>
            </div>
        </div>

        <h2>Ikuti Kami</h2>
        <p>Temukan informasi dan kegiatan desa.</p>

        <div class="social">
            <a href="#">f</a>
            <a href="#">▶</a>
            <a href="#">◎</a>
        </div>
    </div>

    <div class="contact-form">
        <h2>Kirim Pesan</h2>

        <?php if ($pesan != ""): ?>
            <div class="message">
                <?= $pesan ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/kontak.php">

            <input type="text" name="nama"
            placeholder="Nama Anda" required>

            <input type="email" name="email"
            placeholder="Email Anda" required>

            <textarea name="pesan"
            placeholder="Pesan Anda" rows="5"
            required></textarea>

            <button type="submit" class="btn">
                Kirim Pesan
            </button>

        </form>
    </div>

</section>

<?php require __DIR__ . '/footer.php'; ?>

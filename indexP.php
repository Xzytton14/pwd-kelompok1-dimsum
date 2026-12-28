<?php 
session_start();
require_once('koneksi.php');
require_once('auth.php');

$menu = mysqli_query($koneksi, 'SELECT * FROM menu ORDER BY kategori ASC');
$daftar_menu = array();

if ($menu) {
    while ($row = mysqli_fetch_assoc($menu)) {
        $daftar_menu[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link rel="stylesheet" href="menu.css">
</head>
<body>
    <?php require_once('sidebar.php'); ?>

    <div class="konten-utama">
        <header>
            <div class="header-utama">
                <div class="header-sekunder">
                    <p class="gerai">DIMSUM PARY</p>
                    <p>Selamat Datang, <span class="nama"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>!</p>
                </div>
                <div class="searchbar">
                    <form action="search.php" method="get" role="search">
                        <input type="search" name="search">
                        <button type="submit">Cari</button>
                    </form>
                </div>
            </div>
        </header>
        <main>
            <div class="kartu-utama">
                <?php if (empty($daftar_menu)): ?>
                    <div class="warning">
                    <h3>Mohon Maaf, Menu Belum Tersedia</h3>
                    </div>
                <?php else: ?>
                    <?php foreach ($daftar_menu as $item): ?>
                        <div class="kartu-menu">
                            <img src="img/<?= htmlspecialchars($item['gambar']); ?>" alt="<?= htmlspecialchars($item['nama_menu']) ?>">
                            <h3><?= htmlspecialchars($item['nama_menu']) ?></h3>
                            <p><?= htmlspecialchars($item['kategori']) ?></p>
                            <span>Rp. <?= number_format($item['harga']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
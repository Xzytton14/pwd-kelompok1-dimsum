<?php 
session_start();
require_once('koneksi.php');
require_once('auth.php');

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $cari = '%' . $search . '%';
    $sql = 'SELECT * FROM menu WHERE nama_menu LIKE ? ORDER BY kategori ASC';
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, 's', $cari);
    mysqli_stmt_execute($stmt);
    $menu = mysqli_stmt_get_result($stmt);
} else {
    $menu = mysqli_query($koneksi, 'SELECT * FROM menu ORDER BY kategori ASC');
}
$daftar_menu = array();

if ($menu) {
    while ($row = mysqli_fetch_assoc($menu)) {
        $daftar_menu[] = $row;
    }
}
?>

<link rel="stylesheet" href="menu.css">
<body>
    <div class="utama">
        <header>
            <div class="header-utama">
                <div class="header-sekunder">
                    <p class="gerai">DIMSUM PARY</p>
                    <p>Selamat Datang, <span class="nama"><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></span>!</p>
                </div>
                <div class="searchbar">
                    <form action="indexP.php" method="get" role="search">
                        <input type="search" name="search" value="<?= htmlspecialchars($search ?? ''); ?>">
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
                            <div class="kartu-isi">
                            <img src="img/<?= htmlspecialchars($item['gambar']); ?>" alt="<?= htmlspecialchars($item['nama_menu']) ?>">
                            </div> 
                            <div class="kartu-isi">
                            <h3><?= htmlspecialchars($item['nama_menu']) ?></h3>
                            </div>
                            <div class="kartu-isi">
                            <p><?= htmlspecialchars($item['kategori']) ?></p>    
                            </div>
                            <div class="kartu-isi">
                            <span>Rp. <?= number_format($item['harga']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
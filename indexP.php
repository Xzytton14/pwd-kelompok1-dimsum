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
$nama_pengguna = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'Pelanggan';
$flash_error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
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
                    <p class="gerai">DIMSUM PARTY</p>
                    <p>Selamat Datang, <span class="nama"><?= htmlspecialchars($nama_pengguna); ?></span>!</p>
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
                        <?php $tersedia = ($item['status'] === 'tersedia' && (int)$item['stok'] > 0); ?>
                        <div class="kartu-menu <?= $tersedia ? '' : 'habis'; ?>"
                             <?php if ($tersedia): ?>
                             onclick="tambahKeKeranjang(<?= (int)$item['id']; ?>)"
                             <?php endif; ?>>
                            <img src="img/<?= htmlspecialchars($item['gambar']); ?>" alt="<?= htmlspecialchars($item['nama_menu']) ?>">
                            <h3><?= htmlspecialchars($item['nama_menu']) ?></h3>
                            <p><?= htmlspecialchars($item['kategori']) ?></p>
                            <span>Rp. <?= number_format($item['harga']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php
                $cart = $_SESSION['cart'] ?? [];
                $total_harga = 0;
                foreach ($cart as $c) {
                    $total_harga += (int)$c['harga'] * (int)$c['jumlah'];
                }
            ?>
            <section class="keranjang">
                <div class="keranjang-header">
                    <div class="isi-header">
                        <h2>Keranjang</h2>
                        <?php if (!empty($cart)): ?>
                            <form action="proses_keranjang.php" method="post" onsubmit="return confirm('Kosongkan keranjang?');">
                                <input type="hidden" name="action" value="clear">
                                <input type="hidden" name="search" value="<?= htmlspecialchars($search); ?>">
                                <button type="submit" class="btn-kosongkan">Kosongkan</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="keranjang-main">
                    <?php if (empty($cart)): ?>
                        <div class="isi-main">
                            <p>Belum ada pesanan</p>
                        </div>
                    <?php else: ?>
                        <div class="keranjang-daftar">
                            <?php foreach ($cart as $id => $c): ?>
                                <?php $subtotal = (int)$c['harga'] * (int)$c['jumlah']; ?>
                                <div class="keranjang-item">
                                    <div class="keranjang-item-atas">
                                        <strong><?= htmlspecialchars($c['nama_menu']); ?></strong>
                                        <form action="proses_keranjang.php" method="post">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="menu_id" value="<?= (int)$id; ?>">
                                            <input type="hidden" name="search" value="<?= htmlspecialchars($search); ?>">
                                            <button type="submit" class="btn-hapus-item" title="Hapus">&times;</button>
                                        </form>
                                    </div>
                                    <div class="keranjang-item-bawah">
                                        <span>Rp. <?= number_format($subtotal, 0); ?></span>
                                        <div class="qty-kontrol">
                                            <form action="proses_keranjang.php" method="post">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="menu_id" value="<?= (int)$id; ?>">
                                                <input type="hidden" name="delta" value="-1">
                                                <input type="hidden" name="search" value="<?= htmlspecialchars($search); ?>">
                                                <button type="submit" class="btn-qty">-</button>
                                            </form>
                                            <span><?= (int)$c['jumlah']; ?></span>
                                            <form action="proses_keranjang.php" method="post">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="menu_id" value="<?= (int)$id; ?>">
                                                <input type="hidden" name="delta" value="1">
                                                <input type="hidden" name="search" value="<?= htmlspecialchars($search); ?>">
                                                <button type="submit" class="btn-qty">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="keranjang-footer">
                    <div class="isi-footer">
                        <p>Total Harga</p>
                        <strong><?= $total_harga > 0 ? 'Rp. ' . number_format($total_harga, 0) : 'Rp. -'; ?></strong>
                    </div>

                    <?php if (!empty($cart)): ?>
                        <form action="proses_pesanan.php" method="post" class="form-pesanan">
                            <div class="field-pesanan">
                                <label for="nomor_meja">Nomor Meja</label>
                                <select name="nomor_meja" id="nomor_meja" required>
                                    <option value="">-- Pilih Meja --</option>
                                    <?php for ($m = 1; $m <= 10; $m++): ?>
                                        <option value="<?= $m; ?>">Meja <?= $m; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <button type="submit" class="btn-lanjut">Lanjut ke Pembayaran</button>
                        </form>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

    <form id="form-tambah-cart" action="proses_keranjang.php" method="post" style="display:none;">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="menu_id" id="cart-menu-id">
        <input type="hidden" name="search" value="<?= htmlspecialchars($search); ?>">
    </form>

    <script>
        function tambahKeKeranjang(menuId) {
            document.getElementById('cart-menu-id').value = menuId;
            document.getElementById('form-tambah-cart').submit();
        }
    </script>
</body>
</html>
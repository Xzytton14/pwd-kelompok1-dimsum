<?php
require_once('koneksi.php');
require_once('auth.php');

$user_id = (int)($_SESSION['user_id'] ?? 0);

$kode_pesanan = trim($_GET['kode'] ?? '');
if ($kode_pesanan === '') {
    header('Location: riwayat_pesanan.php');
    exit();
}

$sql = 'SELECT pesanan.*, users.nama_lengkap 
        FROM pesanan 
        JOIN users ON pesanan.user_id = users.id 
        WHERE pesanan.kode_pesanan = ? AND pesanan.user_id = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'si', $kode_pesanan, $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data_pesanan = $hasil ? mysqli_fetch_assoc($hasil) : null;

if (!$data_pesanan) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan.';
    header('Location: riwayat_pesanan.php');
    exit();
}

$pesanan_id = (int)$data_pesanan['id'];
$sql_item = 'SELECT detail_pesanan.jumlah, detail_pesanan.harga_satuan, detail_pesanan.subtotal, menu.nama_menu 
             FROM detail_pesanan 
             JOIN menu ON detail_pesanan.menu_id = menu.id 
             WHERE detail_pesanan.pesanan_id = ?';
$stmt_item = mysqli_prepare($koneksi, $sql_item);
mysqli_stmt_bind_param($stmt_item, 'i', $pesanan_id);
mysqli_stmt_execute($stmt_item);
$result_item = mysqli_stmt_get_result($stmt_item);

$daftar_item = array();
if ($result_item) {
    while ($row = mysqli_fetch_assoc($result_item)) {
        $daftar_item[] = $row;
    }
}

$nama_pengguna = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'Pelanggan';
$flash_error = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran</title>
    <link rel="stylesheet" href="menu.css">
    <link rel="stylesheet" href="riwayat.css">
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
                <div class="nav-kembali">
                    <a href="riwayat_pesanan.php">Kembali ke Riwayat</a>
                </div>
            </div>
        </header>

        <main>
            <?php if ($data_pesanan['status_pembayaran'] === 'lunas'): ?>
                <section class="status-banner status-lunas">
                    <div class="status-ikon">&#10003;</div>
                    <div>
                        <h2>Pembayaran Berhasil!</h2>
                        <p>Pesananmu sedang diteruskan ke dapur</p>
                    </div>
                </section>
            <?php elseif ($data_pesanan['status_pembayaran'] === 'menunggu'): ?>
                <section class="status-banner status-menunggu">
                    <div class="status-ikon">!</div>
                    <div>
                        <h2>Menunggu Pembayaran</h2>
                        <p>Silakan selesaikan pembayaran di kasir / QRIS</p>
                    </div>
                </section>
            <?php endif; ?>

            <section class="info-pesanan">
                <h2>Detail Pesanan</h2>
                <p><strong>Kode Pesanan:</strong> <?= htmlspecialchars($data_pesanan['kode_pesanan']); ?></p>
                <p><strong>Nama Pemesan:</strong> <?= htmlspecialchars($data_pesanan['nama_lengkap']); ?></p>
                <p><strong>Tanggal:</strong> <?= htmlspecialchars($data_pesanan['created_at']); ?></p>
                <p><strong>Nomor Meja:</strong> <?= htmlspecialchars($data_pesanan['nomor_meja']); ?></p>
                <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($data_pesanan['metode_pembayaran']); ?></p>
                <p><strong>Status Pembayaran:</strong> <?= htmlspecialchars($data_pesanan['status_pembayaran']); ?></p>
            </section>

            <section class="rincian-item">
                <h3>Rincian Item</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($daftar_item as $item): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($item['nama_menu']); ?></td>
                                <td>Rp. <?= number_format((int)$item['harga_satuan'], 0, ',', '.'); ?></td>
                                <td><?= (int)$item['jumlah']; ?></td>
                                <td>Rp. <?= number_format((int)$item['subtotal'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <p><strong>Total Harga:</strong> Rp. <?= number_format((int)$data_pesanan['total_harga'], 0, ',', '.'); ?></p>

                <div class="aksi-pembayaran">
                    <button type="button" class="btn-cetak" onclick="window.print()">Unduh Struk</button>
                    <a href="riwayat_pesanan.php" class="btn-aksi btn-riwayat">Lihat Riwayat Pesanan</a>
                    <a href="indexP.php" class="btn-aksi btn-beranda">Kembali ke Beranda</a>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
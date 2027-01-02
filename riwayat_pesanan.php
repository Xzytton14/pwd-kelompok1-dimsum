<?php
require_once('koneksi.php');
require_once('auth.php');

$user_id = (int)($_SESSION['user_id'] ?? 0);

$sql = 'SELECT * FROM pesanan WHERE user_id = ? ORDER BY created_at DESC';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$pesanan = mysqli_stmt_get_result($stmt);

$daftar_pesanan = array();
if ($pesanan) {
    while ($row = mysqli_fetch_assoc($pesanan)) {
        $daftar_pesanan[] = $row;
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
    <title>Riwayat Pesanan</title>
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
                    <a href="indexP.php">Kembali ke Menu</a>
                </div>
            </div>
        </header>

        <main>
            <?php if ($flash_error): ?>
                <div class="warning">
                    <p><?= htmlspecialchars($flash_error); ?></p>
                </div>
            <?php endif; ?>

            <?php if (empty($daftar_pesanan)): ?>
                <div class="warning">
                    <h3>Belum Ada Riwayat Pesanan</h3>
                    <p>Kamu belum pernah melakukan pesanan. <a href="indexP.php">Pesan menu sekarang</a>.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Meja</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($daftar_pesanan as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['kode_pesanan']); ?></td>
                                <td><?= htmlspecialchars($row['created_at']); ?></td>
                                <td><?= htmlspecialchars($row['nomor_meja']); ?></td>
                                <td><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
                                <td><?= htmlspecialchars($row['status_pembayaran']); ?></td>
                                <td>Rp. <?= number_format((int)$row['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <a href="detail_pesanan.php?id=<?= (int)$row['id']; ?>">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
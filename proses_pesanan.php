<?php
require_once('auth.php');
require_once('koneksi.php');

$cart = $_SESSION['cart'] ?? [];
$nomorMeja = trim($_POST['nomor_meja'] ?? '');

if (empty($cart) || $nomorMeja === '') {
    header('Location: indexP.php');
    exit();
}

$userId = (int)$_SESSION['user_id'];
$kodePesanan = 'ORD-' . date('His') . rand(10, 99);
$totalHarga = 0;

foreach ($cart as $item) {
    $totalHarga += (int)$item['harga'] * (int)$item['jumlah'];
}

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO pesanan (user_id, kode_pesanan, nomor_meja, total_harga, metode_pembayaran, status_pembayaran) VALUES (?, ?, ?, ?, 'cash', 'menunggu')"
);
mysqli_stmt_bind_param($stmt, 'issi', $userId, $kodePesanan, $nomorMeja, $totalHarga);
mysqli_stmt_execute($stmt);
$pesananId = mysqli_insert_id($koneksi);

$stmtDetail = mysqli_prepare(
    $koneksi,
    'INSERT INTO detail_pesanan (pesanan_id, menu_id, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)'
);
$stmtStok = mysqli_prepare($koneksi, 'UPDATE menu SET stok = stok - ? WHERE id = ?');

foreach ($cart as $menuId => $item) {
    $mid = (int)$menuId;
    $jumlah = (int)$item['jumlah'];
    $harga = (int)$item['harga'];
    $subtotal = $harga * $jumlah;

    mysqli_stmt_bind_param($stmtDetail, 'iiiii', $pesananId, $mid, $jumlah, $harga, $subtotal);
    mysqli_stmt_execute($stmtDetail);

    mysqli_stmt_bind_param($stmtStok, 'ii', $jumlah, $mid);
    mysqli_stmt_execute($stmtStok);
}

$_SESSION['cart'] = [];
header('Location: pembayaran.php?kode=' . $kodePesanan);
exit();

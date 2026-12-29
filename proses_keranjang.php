<?php
require_once('auth.php');
require_once('koneksi.php');

$action = $_POST['action'] ?? '';
$menuId = (int)($_POST['menu_id'] ?? 0);

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add' && $menuId > 0) {
    $stmt = mysqli_prepare($koneksi, 'SELECT nama_menu, harga FROM menu WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $menuId);
    mysqli_stmt_execute($stmt);
    $menu = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($menu) {
        $jumlah = ($_SESSION['cart'][$menuId]['jumlah'] ?? 0) + 1;
        $_SESSION['cart'][$menuId] = [
            'nama_menu' => $menu['nama_menu'],
            'harga'     => (int)$menu['harga'],
            'jumlah'    => $jumlah,
        ];
    }
} elseif ($action === 'update' && isset($_SESSION['cart'][$menuId])) {
    $jumlah = $_SESSION['cart'][$menuId]['jumlah'] + (int)($_POST['delta'] ?? 0);
    if ($jumlah <= 0) {
        unset($_SESSION['cart'][$menuId]);
    } else {
        $_SESSION['cart'][$menuId]['jumlah'] = $jumlah;
    }
} elseif ($action === 'remove') {
    unset($_SESSION['cart'][$menuId]);
} elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
}

header('Location: indexP.php');
exit();

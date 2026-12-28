<?php
session_start();
require_once('koneksi.php');

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'];

$sql = 'SELECT id, nama_lengkap, username, password, role FROM users WHERE username = ?';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['password'] = $user['password'];
    $_SESSION['role'] = $user['role'];

    if ($_SESSION['role'] === 'pelanggan') {
        header('location: indexP.php');
        exit();
    } else {
        header('location: indexA.php');
        exit();
    }
} else {
$_SESSION['error'] = 'Username atau password salah';
header('location: login.php');
exit();
}
?>
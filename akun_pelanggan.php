<?php
require_once('koneksi.php');

$nama = 'pelanggan';
$username = 'pelanggan';
$password = 'pelanggan123';
$role = 'pelanggan';

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = 'INSERT INTO users (nama_lengkap, username, password, role) VALUES (?, ?, ?, ?)';
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'ssss', $nama, $username, $hash, $role);

if (mysqli_execute($stmt)) {
    echo "User " . htmlspecialchars($username) . " berhasil ditambahkan.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>
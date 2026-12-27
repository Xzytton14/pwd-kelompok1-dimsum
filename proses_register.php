<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('location: register.php');
    exit();
}

$nama = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'];

$errors = array();

if (empty($nama)) {
    $errors[] = 'Nama harus diisi';
}

if (empty($username)) {
    $errors[] = 'Username harus diisi';
}

if (empty($password)) {
    $errors[] = 'Password harus diisi';
} elseif(strlen($password) < 8) {
    $errors[] = 'Password minimal 8 karakter';
} 

$berhasil = false;
$pesan_db = '';

if (empty($errors)) {
    require_once('koneksi.php');

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = 'INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)';
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sss', $nama, $username, $hash);
        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            if (mysqli_errno($koneksi) == 1062) {
                $errors[] = 'Username sudah digunakan, pilih yang lain.';
            } else {
            $pesan_db = mysqli_stmt_error($stmt);
            }
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);

    if ($berhasil) {
        header('location: login.php');
        exit();
    }
}

if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header('location: register.php');
        exit();
    }
?>
<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_dimsum';

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die ('Koneksi tidak terhubung: ' . htmlspecialchars(mysqli_connect_error()));
}
?>
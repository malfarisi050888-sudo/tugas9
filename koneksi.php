<?php
$host = "localhost";
$username = "xirpl2-31"; // Ganti dengan username database Anda
$password = "3095660029"; // Ganti dengan password database Anda
$database = "db_xirpl2-31_1"; // Ganti dengan nama database Anda

$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}
?>
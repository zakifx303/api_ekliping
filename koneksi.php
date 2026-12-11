<?php
// Lokasi file: C:\laragon\www\api_ekliping\koneksi.php

require_once __DIR__ . '/security_headers.php';

$host = "localhost";
$user = "root";       // Username bawaan Laragon/XAMPP
$pass = "";           // Password bawaan kosong
$db   = "db_ekliping"; // Nama database yang baru Anda buat

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
// Jika berhasil, layar akan putih kosong (ini normal, agar tidak mengganggu data yang dikirim)
?>
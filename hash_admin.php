<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\hash_admin.php

include 'koneksi.php';

$password_asli = "admin123";
// Mengubah password menjadi hash acak menggunakan algoritma Bcrypt (Standar PHP)
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

// Memperbarui data admin di database
$sql = "UPDATE users SET password = '$password_hash' WHERE username = 'admin'";

if(mysqli_query($koneksi, $sql)){
    echo "Sukses! Password admin di database sekarang sudah di-hash.<br>";
    echo "Bentuk Hash-nya: " . $password_hash;
} else {
    echo "Gagal: " . mysqli_error($koneksi);
}
?>
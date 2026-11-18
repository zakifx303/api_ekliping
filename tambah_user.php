<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\tambah_user.php

include 'koneksi.php';

// Menangkap data dari URL browser (menggunakan $_GET)
$username = $_GET['user'] ?? '';
$password = $_GET['pass'] ?? '';
$nama = $_GET['nama'] ?? '';

if ($username != '' && $password != '' && $nama != '') {
    // 1. Cek apakah username sudah ada agar tidak ganda
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "Gagal: Username '$username' sudah terpakai. Pilih yang lain.";
        exit;
    }

    // 2. Hash password-nya
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 3. Masukkan ke database
    $sql = "INSERT INTO users (username, password, nama_lengkap) 
            VALUES ('$username', '$password_hash', '$nama')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<h1>SUKSES!</h1>";
        echo "User baru berhasil ditambahkan:<br>";
        echo "- Username: <b>$username</b><br>";
        echo "- Nama Lengkap: <b>$nama</b><br>";
        echo "- Password Hash: $password_hash";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
} else {
    echo "<b>Cara Penggunaan:</b><br>";
    echo "Tambahkan parameter ?user=...&pass=...&nama=... di akhir URL<br><br>";
    echo "Contoh:<br>";
    echo "http://127.0.0.1/api_ekliping/tambah_user.php?user=humas01&pass=rahasia123&nama=Tim Humas Kemenag";
}
?>
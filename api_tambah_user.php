<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\api_tambah_user.php
include 'koneksi.php';

$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username != '' && $password != '' && $nama_lengkap != '') {
    // Cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo json_encode(["status" => "gagal", "pesan" => "Username sudah terpakai!"]);
        exit;
    }

    // Hash password demi keamanan
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password_hash', '$nama_lengkap')";
    
    if (mysqli_query($koneksi, $sql)) {
        echo json_encode(["status" => "sukses", "pesan" => "User baru berhasil dibuat!"]);
    } else {
        echo json_encode(["status" => "gagal", "pesan" => "Gagal membuat user."]);
    }
} else {
    echo json_encode(["status" => "gagal", "pesan" => "Semua kolom harus diisi."]);
}
?>
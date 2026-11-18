<?php
// Lokasi: D:\software\laragon\www\api_ekliping\ubah_password.php
include 'koneksi.php';

$username = $_POST['username'] ?? '';
$password_baru = $_POST['password_baru'] ?? '';

if (empty($username) || empty($password_baru)) {
    echo json_encode(["status" => "gagal", "pesan" => "Data tidak boleh kosong!"]);
    exit;
}

// Enkripsi kata sandi baru dengan Bcrypt
$hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = '$hashed_password' WHERE username = '$username'";

if (mysqli_query($koneksi, $sql)) {
    echo json_encode(["status" => "sukses", "pesan" => "Password berhasil diubah! Silakan login kembali."]);
} else {
    echo json_encode(["status" => "gagal", "pesan" => "Database error: " . mysqli_error($koneksi)]);
}
?>
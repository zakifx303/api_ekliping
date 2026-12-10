<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\api_tambah_user.php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

$admin_username = $_POST['admin_username'] ?? '';
$admin_password = $_POST['admin_password'] ?? '';

if (!is_string($admin_username) || !is_string($admin_password)
    || $admin_username !== 'admin' || $admin_password === '') {
    http_response_code(403);
    echo json_encode(["status" => "gagal", "pesan" => "Autentikasi admin diperlukan."]);
    exit;
}

$stmt_admin = mysqli_prepare($koneksi, "SELECT password FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt_admin, "s", $admin_username);
mysqli_stmt_execute($stmt_admin);
$hasil_admin = mysqli_stmt_get_result($stmt_admin);
$data_admin = mysqli_fetch_assoc($hasil_admin);
mysqli_stmt_close($stmt_admin);

if (!$data_admin || !password_verify($admin_password, $data_admin['password'])) {
    http_response_code(403);
    echo json_encode(["status" => "gagal", "pesan" => "Autentikasi admin tidak valid."]);
    exit;
}

$nama_lengkap = $_POST['nama_lengkap'] ?? '';
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!is_string($nama_lengkap) || !is_string($username) || !is_string($password)
    || $username === '' || $password === '' || $nama_lengkap === '') {
    http_response_code(400);
    echo json_encode(["status" => "gagal", "pesan" => "Semua kolom harus diisi."]);
    exit;
}

// Cek apakah username sudah ada
$stmt_cek = mysqli_prepare($koneksi, "SELECT username FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt_cek, "s", $username);
mysqli_stmt_execute($stmt_cek);
$hasil_cek = mysqli_stmt_get_result($stmt_cek);
$username_ada = mysqli_num_rows($hasil_cek) > 0;
mysqli_stmt_close($stmt_cek);
if ($username_ada) {
    echo json_encode(["status" => "gagal", "pesan" => "Username sudah terpakai!"]);
    exit;
}

// Hash password demi keamanan
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt_tambah = mysqli_prepare($koneksi, "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt_tambah, "sss", $username, $password_hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt_tambah)) {
    mysqli_stmt_close($stmt_tambah);
    echo json_encode(["status" => "sukses", "pesan" => "User baru berhasil dibuat!"]);
} else {
    mysqli_stmt_close($stmt_tambah);
    echo json_encode(["status" => "gagal", "pesan" => "Gagal membuat user."]);
}
?>
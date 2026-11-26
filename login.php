<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\login.php

include 'koneksi.php';

// Menangkap data dari aplikasi Flutter
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username != '' && $password != '') {

    // 1. Siapkan "formulir terkunci": tanda ? adalah kolom kosong untuk username
    $stmt = mysqli_prepare($koneksi, "SELECT password, nama_lengkap FROM users WHERE username = ?");

    // 2. Isi kolom ? dengan username (huruf "s" artinya isinya teks/string)
    mysqli_stmt_bind_param($stmt, "s", $username);

    // 3. Jalankan, lalu ambil hasilnya
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $data  = mysqli_fetch_assoc($hasil);

    if ($data) {
        // 4. Cocokkan password yang diketik dengan hash di database
        if (password_verify($password, $data['password'])) {
            echo json_encode([
                "status" => "sukses",
                "pesan" => "Login Berhasil",
                "nama_lengkap" => $data['nama_lengkap']
            ]);
        } else {
            echo json_encode([
                "status" => "gagal",
                "pesan" => "Password yang Anda masukkan salah!"
            ]);
        }
    } else {
        echo json_encode([
            "status" => "gagal",
            "pesan" => "Username tidak terdaftar!"
        ]);
    }

    mysqli_stmt_close($stmt);

} else {
    echo json_encode([
        "status" => "gagal",
        "pesan" => "Username dan Password tidak boleh kosong"
    ]);
}
?>
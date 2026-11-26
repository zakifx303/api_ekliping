<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\login.php

include 'koneksi.php';

// Menangkap data dari aplikasi Flutter
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? ''; // Ini yang diketik user di layar HP (misal: admin123)

if ($username != '' && $password != '') {
    // 1. Cari hanya berdasarkan username-nya saja
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $query = mysqli_query($koneksi, $sql);
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // 2. Gunakan password_verify untuk mencocokkan teks ketikan dengan hash di database
        if (password_verify($password, $data['password'])) {
            echo json_encode([
                "status" => "sukses",
                "pesan" => "Login Berhasil",
                "nama_lengkap" => $data['nama_lengkap']
            ]);
        } else {
            // Jika username benar, tapi password salah
            echo json_encode([
                "status" => "gagal",
                "pesan" => "Password yang Anda masukkan salah!"
            ]);
        }
    } else {
        // Jika username tidak ditemukan di database
        echo json_encode([
            "status" => "gagal",
            "pesan" => "Username tidak terdaftar!"
        ]);
    }
} else {
    echo json_encode([
        "status" => "gagal",
        "pesan" => "Username dan Password tidak boleh kosong"
    ]);
}
?>
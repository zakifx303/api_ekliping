<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\ambil_kliping.php
include 'koneksi.php';

// Melakukan JOIN untuk mengambil nama_lengkap berdasarkan username_pengunggah
$sql = "SELECT kliping_berita.*, users.nama_lengkap 
        FROM kliping_berita 
        LEFT JOIN users ON kliping_berita.username_pengunggah = users.username 
        ORDER BY kliping_berita.id DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];

while($row = mysqli_fetch_assoc($query)){
    // Logika tambahan: Jika data lama tidak memiliki nama_lengkap, pakai username atau default "Admin"
    if (empty($row['nama_lengkap'])) {
        $row['nama_lengkap'] = $row['username_pengunggah'] ?? 'Admin Humas';
    }
    $data[] = $row;
}

echo json_encode($data);
?>
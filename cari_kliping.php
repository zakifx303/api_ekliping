<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\cari_kliping.php

include 'koneksi.php';

// Menangkap kata kunci dari Flutter (jika kosong, anggap tidak ada pencarian)
$keyword = $_GET['keyword'] ?? '';

// Cari berita yang judul atau deskripsinya mirip dengan kata kunci
$sql = "SELECT * FROM kliping_berita 
        WHERE judul LIKE '%$keyword%' OR deskripsi LIKE '%$keyword%' 
        ORDER BY id DESC";

$query = mysqli_query($koneksi, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>
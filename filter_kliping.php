<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\filter_kliping.php

include 'koneksi.php';

// Menangkap tanggal dari Flutter
$start_date = $_GET['start'] ?? '';
$end_date = $_GET['end'] ?? '';

// Jika kedua tanggal diisi, lakukan filter pada kolom created_at
if ($start_date != '' && $end_date != '') {
    // Tambahkan jam agar mencakup 1 hari penuh dari jam 00:00 sampai 23:59
    $start = $start_date . " 00:00:00";
    $end = $end_date . " 23:59:59";
    
    $sql = "SELECT * FROM kliping_berita 
            WHERE created_at BETWEEN '$start' AND '$end' 
            ORDER BY id DESC";
} else {
    // Jika tidak ada filter, tampilkan semua (atau bisa dikosongkan)
    $sql = "SELECT * FROM kliping_berita ORDER BY id DESC";
}

$query = mysqli_query($koneksi, $sql);
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode($data);
?>
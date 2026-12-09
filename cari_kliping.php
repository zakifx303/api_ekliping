<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\cari_kliping.php

include 'koneksi.php';

// Menangkap kata kunci dari Flutter (jika kosong, anggap tidak ada pencarian)
$keyword = $_GET['keyword'] ?? '';

// Tanda % dan _ punya arti khusus di pencarian LIKE.
// Kita netralkan supaya dianggap huruf biasa, lalu bungkus % di kiri-kanan
// agar pencarian mencocokkan kata di bagian mana pun.
$kataCari = '%' . addcslashes($keyword, '%_\\') . '%';

// 1. Siapkan "formulir terkunci": tanda ? adalah dua kolom kosong
$stmt = mysqli_prepare($koneksi, "SELECT * FROM kliping_berita 
        WHERE judul LIKE ? OR deskripsi LIKE ? 
        ORDER BY id DESC");

// 2. Isi dua kolom itu dengan kata cari ("ss" artinya dua isian berupa teks)
mysqli_stmt_bind_param($stmt, "ss", $kataCari, $kataCari);

// 3. Jalankan, lalu ambil hasilnya
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

mysqli_stmt_close($stmt);

echo json_encode($data);
?>
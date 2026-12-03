<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\hapus_kliping.php

include 'koneksi.php';

// Menangkap ID berita yang ingin dihapus
$id = (int)($_POST['id'] ?? 0);

if ($id > 0) {
    // 1. Cari dulu nama gambarnya di database sebelum datanya dihapus
    $query = mysqli_query($koneksi, "SELECT gambar FROM kliping_berita WHERE id = '$id'");
    $row = mysqli_fetch_assoc($query);
    
    if ($row) {
        $nama_gambar = $row['gambar'];
        
        // 2. Jika ada gambarnya, hapus file fisiknya dari folder uploads
        if ($nama_gambar != "" && $nama_gambar != "default.png" && file_exists("uploads/" . $nama_gambar)) {
            unlink("uploads/" . $nama_gambar); 
        }
        
        // 3. Hapus data teksnya dari database
        $sql = "DELETE FROM kliping_berita WHERE id = '$id'";
        if (mysqli_query($koneksi, $sql)) {
            echo json_encode(["status" => "sukses", "pesan" => "Data berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "gagal", "pesan" => "Gagal menghapus dari database"]);
        }
    } else {
        echo json_encode(["status" => "gagal", "pesan" => "Data tidak ditemukan"]);
    }
} else {
    echo json_encode(["status" => "gagal", "pesan" => "ID tidak valid"]);
}
?>
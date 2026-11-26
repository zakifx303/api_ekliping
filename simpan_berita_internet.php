<?php
// Lokasi: D:\software\laragon\www\api_ekliping\simpan_berita_internet.php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

// 1. Panggil koneksi database dan mesin preprocessing/prediksi
include 'koneksi.php';
include 'preprocessing.php';
include 'prediksi_bayes.php';
include 'tentukan_kategori.php';

// 2. Tangkap data yang dikirim dari Flutter (format JSON)
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak ditemukan']);
    exit;
}

// 3. Ambil nilai-nilainya dan bersihkan dari karakter aneh (Escape string)
$judul = mysqli_real_escape_string($koneksi, $data['judul']);
$deskripsi = mysqli_real_escape_string($koneksi, $data['deskripsi']);
$sumber = mysqli_real_escape_string($koneksi, $data['sumber']); // Ini berisi URL
$tanggal = mysqli_real_escape_string($koneksi, $data['tanggal']); 

// 4. Tetapkan nilai default dan prediksi sentimen dari isi berita
$gambar = "default.png";
$username_pengunggah = mysqli_real_escape_string($koneksi, trim($data['username'] ?? '') ?: 'admin');
$teks_gabungan = $judul . " " . $deskripsi;
$kategori = tentukanKategori($teks_gabungan);
$sentimen = tebakSentimen($teks_gabungan, $koneksi);

// 5. Susun perintah SQL (Pastikan nama kolom sesuai dengan di phpMyAdmin Anda)
// Asumsi: kolom tanggal bernama 'created_at'
$query = "INSERT INTO kliping_berita (judul, sumber, kategori, sentimen, deskripsi, gambar, created_at, username_pengunggah) 
          VALUES ('$judul', '$sumber', '$kategori', '$sentimen', '$deskripsi', '$gambar', '$tanggal', '$username_pengunggah')";

// 6. Eksekusi dan kirim jawaban ke Flutter
if (mysqli_query($koneksi, $query)) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Berita berhasil ditambahkan ke Beranda!']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan: ' . mysqli_error($koneksi)]);
}
?>
<?php

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include 'koneksi.php';
include 'preprocessing.php'; 
include 'prediksi_bayes.php'; 
include 'tentukan_kategori.php';

$judul         = $_POST['judul'] ?? '';
$sumber        = $_POST['sumber'] ?? '';
$kategori      = trim($_POST['kategori'] ?? '');
$deskripsi     = $_POST['deskripsi'] ?? '';
$sentimenInput = trim($_POST['sentimen'] ?? '') ?: 'Otomatis';
$usernamePengunggah = trim($_POST['username'] ?? '') ?: 'admin';

if ($kategori === '' || strtolower($kategori) === 'otomatis') {
    $kategori = tentukanKategori($judul . " " . $deskripsi);
}

// 1. INSIALISASI NAMA GAMBAR DEFAULT DI ATAS (PENCEGAH WARNING)
$namaFileGambar = 'default.png';

// 2. TANGANI UPLOAD FILE JIKA ADA
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $ekstensi = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $namaFileGambar = time() . '_' . uniqid() . '.' . $ekstensi;
    
    // Buat folder uploads jika belum ada
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $namaFileGambar);
}

// 3. TENTUKAN SENTIMEN (OTOMATIS AI ATAU MANUAL)
if (strtolower($sentimenInput) === 'otomatis' || $sentimenInput === '') {
    $teksGabungan = $judul . " " . $deskripsi;
    $sentimen = tebakSentimen($teksGabungan, $koneksi);
} else {
    $sentimen = $sentimenInput;
}

// 4. PROSES SIMPAN KE DATABASE
$judulAman     = mysqli_real_escape_string($koneksi, $judul);
$sumberAman    = mysqli_real_escape_string($koneksi, $sumber);
$kategoriAman  = mysqli_real_escape_string($koneksi, $kategori);
$deskripsiAman = mysqli_real_escape_string($koneksi, $deskripsi);
$sentimenAman  = mysqli_real_escape_string($koneksi, $sentimen);
$usernameAman  = mysqli_real_escape_string($koneksi, $usernamePengunggah);

$query = "INSERT INTO kliping_berita (judul, sumber, kategori, sentimen, deskripsi, gambar, created_at, username_pengunggah) 
          VALUES ('$judulAman', '$sumberAman', '$kategoriAman', '$sentimenAman', '$deskripsiAman', '$namaFileGambar', NOW(), '$usernameAman')";

if (mysqli_query($koneksi, $query)) {
    // Jika user memilih manual, latih AI sekalian
    if (strtolower($sentimenInput) !== 'otomatis' && $sentimenInput !== '') {
        $teksBersih = bersihkanTeks($judul . " " . $deskripsi);
        $frekuensiKata = array_count_values(explode(" ", $teksBersih));
        $kolomTarget = strtolower($sentimen);

        if (in_array($kolomTarget, ['positif', 'negatif', 'netral'])) {
            foreach ($frekuensiKata as $kata => $jumlah) {
                if (trim($kata) === '') continue;
                $kataAman = mysqli_real_escape_string($koneksi, $kata);
                mysqli_query($koneksi, "INSERT INTO bayes_kata (kata, $kolomTarget) VALUES ('$kataAman', $jumlah) 
                                        ON DUPLICATE KEY UPDATE $kolomTarget = $kolomTarget + $jumlah");
            }
        }
    }

    echo json_encode([
        'status' => 'sukses',
        'pesan' => 'Kliping berhasil ditambahkan',
        'kategori terdeteksi' => $kategori,
        'sentimen terdeteksi' => $sentimen
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'pesan' => 'Gagal query database: ' . mysqli_error($koneksi)
    ]);
}
?>
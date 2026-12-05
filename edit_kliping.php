<?php
// Lokasi: D:\software\laragon\www\api_ekliping\edit_kliping.php
include 'koneksi.php';
include 'preprocessing.php'; // Panggil fungsi bersihkanTeks jika ingin membersihkan teks sebelum disimpan
include 'validasi_gambar.php'; // Panggil fungsi validasi gambar

$id = (int)($_POST['id'] ?? 0);
$judul = $_POST['judul'] ?? '';
$sumber = $_POST['sumber'] ?? '';
$kategori = $_POST['kategori'] ?? '';
$sentimen = $_POST['sentimen'] ?? '';
$deskripsi = $_POST['deskripsi'] ?? '';

// Versi aman untuk dimasukkan ke database (karakter berbahaya dinetralkan)
$judulAman     = mysqli_real_escape_string($koneksi, $judul);
$sumberAman    = mysqli_real_escape_string($koneksi, $sumber);
$kategoriAman  = mysqli_real_escape_string($koneksi, $kategori);
$sentimenAman  = mysqli_real_escape_string($koneksi, $sentimen);
$deskripsiAman = mysqli_real_escape_string($koneksi, $deskripsi);

// Set zona waktu Jakarta agar penanda "diedit" sesuai waktu lokal
date_default_timezone_set('Asia/Jakarta');
$waktu_sekarang = date('Y-m-d H:i:s');

if ($id <= 0) {
    echo json_encode(["status" => "gagal", "pesan" => "ID Kliping tidak ditemukan."]);
    exit;
}

// 1. Ambil data lama dari database untuk mengecek gambar lama
$sql_lama = "SELECT gambar FROM kliping_berita WHERE id = '$id'";
$q_lama = mysqli_query($koneksi, $sql_lama);
$row = mysqli_fetch_assoc($q_lama);
$nama_gambar_lama = $row['gambar'] ?? '';
$nama_gambar_baru = $nama_gambar_lama; // Secara default, gunakan gambar lama

// 2. Jika user mengunggah gambar baru
// 2. Jika user mengunggah gambar baru
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {

    // Periksa dan simpan gambar baru DULU
    $hasilGambar = simpanGambarAman($_FILES['gambar']);

    if (!$hasilGambar['ok']) {
        echo json_encode(["status" => "ditolak", "pesan" => $hasilGambar['pesan']]);
        exit;
    }

    // Baru setelah gambar baru aman, hapus gambar lama
    // (kecuali default.png, karena dipakai bersama oleh banyak berita)
    if ($nama_gambar_lama != '' && $nama_gambar_lama != 'default.png' && file_exists("uploads/" . $nama_gambar_lama)) {
        unlink("uploads/" . $nama_gambar_lama);
    }

    $nama_gambar_baru = $hasilGambar['nama'];
}

// 3. Update database (menyertakan kolom updated_at)
$sql = "UPDATE kliping_berita SET 
        judul = '$judulAman', 
        deskripsi = '$deskripsiAman', 
        kategori = '$kategoriAman', 
        sumber = '$sumberAman', 
        sentimen = '$sentimenAman', 
        gambar = '$nama_gambar_baru',
        updated_at = '$waktu_sekarang' 
        WHERE id = '$id'";

if ($eksekusi_update = mysqli_query($koneksi, $sql)) {
    $teks_mentah = $judul . " " . $deskripsi;
    $teks_bersih = bersihkanTeks($teks_mentah);
    $array_kata = explode(" ", $teks_bersih);
    $frekuensi_kata = array_count_values($array_kata);
    $kolom_target = strtolower($sentimen);

    if (in_array($kolom_target, ['positif', 'negatif', 'netral'], true)) {
        foreach ($frekuensi_kata as $kata => $jumlah_muncul) {
            if (trim($kata) === '') {
                continue;
            }

            $kata_aman = mysqli_real_escape_string($koneksi, $kata);
            $query_bayes = "INSERT INTO bayes_kata (kata, $kolom_target)
                            VALUES ('$kata_aman', $jumlah_muncul)
                            ON DUPLICATE KEY UPDATE
                            $kolom_target = $kolom_target + $jumlah_muncul";

            if (!mysqli_query($koneksi, $query_bayes)) {
                echo json_encode([
                    "status" => "gagal",
                    "pesan" => "Kliping diperbarui, tetapi training AI gagal: " . mysqli_error($koneksi)
                ]);
                exit;
            }
        }
    } else {
        echo json_encode([
            "status" => "gagal",
            "pesan" => "Kliping diperbarui, tetapi nilai sentimen tidak valid untuk training AI."
        ]);
        exit;
    }

    // Kirim balik data terbaru agar Flutter bisa langsung merender ulang halaman
    $sql_terbaru = "SELECT kliping_berita.*, users.nama_lengkap 
                    FROM kliping_berita 
                    LEFT JOIN users ON kliping_berita.username_pengunggah = users.username 
                    WHERE kliping_berita.id = '$id'";
    $q_terbaru = mysqli_query($koneksi, $sql_terbaru);
    $data_terbaru = mysqli_fetch_assoc($q_terbaru);
    
    echo json_encode([
        "status" => "sukses", 
        "pesan" => "Kliping berhasil diperbarui dan AI selesai belajar!",
        "data" => $data_terbaru
    ]);
} else {
    echo json_encode(["status" => "gagal", "pesan" => "Gagal mengupdate database: " . mysqli_error($koneksi)]);
}
?>
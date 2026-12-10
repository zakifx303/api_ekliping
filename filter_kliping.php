<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\filter_kliping.php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';
include 'validasi_tanggal.php';

// Menangkap tanggal dari Flutter
$start_date = $_GET['start'] ?? '';
$end_date = $_GET['end'] ?? '';

if (!is_string($start_date) || !is_string($end_date)) {
    http_response_code(400);
    echo json_encode(["status" => "gagal", "pesan" => "Format tanggal tidak valid."]);
    exit;
}

$ada_filter = $start_date !== '' || $end_date !== '';
if ($ada_filter && ($start_date === '' || $end_date === '' || !tanggalValid($start_date) || !tanggalValid($end_date))) {
    http_response_code(400);
    echo json_encode(["status" => "gagal", "pesan" => "Tanggal harus valid dengan format YYYY-MM-DD."]);
    exit;
}

if ($ada_filter) {
    // Tambahkan jam agar mencakup 1 hari penuh dari jam 00:00 sampai 23:59
    $start = $start_date . " 00:00:00";
    $end = $end_date . " 23:59:59";

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM kliping_berita WHERE created_at BETWEEN ? AND ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $start, $end);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
} else {
    // Jika tidak ada filter, tampilkan semua (atau bisa dikosongkan)
    $sql = "SELECT * FROM kliping_berita ORDER BY id DESC";
    $query = mysqli_query($koneksi, $sql);
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}

echo json_encode($data);
?>
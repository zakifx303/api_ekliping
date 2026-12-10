<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\api_analitik.php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';
include 'validasi_tanggal.php';

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$ada_filter = $dari !== '' || $sampai !== '';
if (!is_string($dari) || !is_string($sampai)
    || ($ada_filter && ($dari === '' || $sampai === '' || !tanggalValid($dari) || !tanggalValid($sampai)))) {
    http_response_code(400);
    echo json_encode(["status" => "gagal", "pesan" => "Tanggal harus valid dengan format YYYY-MM-DD."]);
    exit;
}

$where = "";
if ($ada_filter) {
    $where = "WHERE DATE(created_at) BETWEEN ? AND ?";
}

function jalankanQueryAman($koneksi, $sql, $ada_filter, $dari, $sampai) {
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($ada_filter) {
        mysqli_stmt_bind_param($stmt, "ss", $dari, $sampai);
    }
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    return $hasil;
}

// 1. Ambil Data untuk Bar Chart (Total Keseluruhan)
$sql_bar = "SELECT sentimen, COUNT(*) as jumlah FROM kliping_berita $where GROUP BY sentimen";
$q_bar = jalankanQueryAman($koneksi, $sql_bar, $ada_filter, $dari, $sampai);
$bar_data = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];

while($row = mysqli_fetch_assoc($q_bar)) {
    $sentimen = ucfirst(strtolower($row['sentimen']));
    if(isset($bar_data[$sentimen])) {
        $bar_data[$sentimen] = (int)$row['jumlah'];
    }
}

// 2. Ambil Data untuk Line Chart (Tren per Hari)
$sql_line = "SELECT DATE(created_at) as tanggal, sentimen, COUNT(*) as jumlah FROM kliping_berita $where GROUP BY DATE(created_at), sentimen ORDER BY tanggal ASC";
$q_line = jalankanQueryAman($koneksi, $sql_line, $ada_filter, $dari, $sampai);

$line_temp = [];
while($row = mysqli_fetch_assoc($q_line)) {
    $tgl = $row['tanggal'];
    $sentimen = ucfirst(strtolower($row['sentimen']));
    
    if(!isset($line_temp[$tgl])) {
        $line_temp[$tgl] = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];
    }
    if(isset($line_temp[$tgl][$sentimen])) {
        $line_temp[$tgl][$sentimen] = (int)$row['jumlah'];
    }
}

// Ubah format data tren menjadi array agar mudah dibaca Flutter
$line_data = [];
foreach($line_temp as $tgl => $counts) {
    $counts['tanggal'] = $tgl;
    $line_data[] = $counts;
}

echo json_encode([
    'bar' => $bar_data,
    'line' => $line_data
]);
?>
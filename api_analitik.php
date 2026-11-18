<?php
// Lokasi file: D:\software\laragon\www\api_ekliping\api_analitik.php
include 'koneksi.php';

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "";
if ($dari != '' && $sampai != '') {
    $where = "WHERE DATE(created_at) BETWEEN '$dari' AND '$sampai'";
}

// 1. Ambil Data untuk Bar Chart (Total Keseluruhan)
$sql_bar = "SELECT sentimen, COUNT(*) as jumlah FROM kliping_berita $where GROUP BY sentimen";
$q_bar = mysqli_query($koneksi, $sql_bar);
$bar_data = ['Positif' => 0, 'Netral' => 0, 'Negatif' => 0];

while($row = mysqli_fetch_assoc($q_bar)) {
    $sentimen = ucfirst(strtolower($row['sentimen']));
    if(isset($bar_data[$sentimen])) {
        $bar_data[$sentimen] = (int)$row['jumlah'];
    }
}

// 2. Ambil Data untuk Line Chart (Tren per Hari)
$sql_line = "SELECT DATE(created_at) as tanggal, sentimen, COUNT(*) as jumlah FROM kliping_berita $where GROUP BY DATE(created_at), sentimen ORDER BY tanggal ASC";
$q_line = mysqli_query($koneksi, $sql_line);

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
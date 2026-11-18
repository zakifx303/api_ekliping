<?php
// Lokasi: D:\software\laragon\www\api_ekliping\analitik.php
include 'koneksi.php';

$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : '';

$whereClause = "";
if (!empty($startDate) && !empty($endDate)) {
    // Asumsi kolom tanggal bernama 'created_at' dan bertipe DATE/DATETIME
    $whereClause = "WHERE DATE(created_at) BETWEEN '$startDate' AND '$endDate'";
}

// 1. Data untuk Distribusi per Kategori (Bar Chart)
$queryKategori = "SELECT sentimen, COUNT(*) as jumlah FROM kliping_berita $whereClause GROUP BY sentimen";
$resultKategori = mysqli_query($koneksi, $queryKategori);
$distribusiKategori = [
    'positif' => 0,
    'netral' => 0,
    'negatif' => 0
];
while ($row = mysqli_fetch_assoc($resultKategori)) {
    $sentimen = strtolower(trim($row['sentimen']));
    if (array_key_exists($sentimen, $distribusiKategori)) {
        $distribusiKategori[$sentimen] = (int)$row['jumlah'];
    }
}

// 2. Data untuk Tren Sentimen (Line Chart)
// Agregasi harian berdasarkan tanggal
$queryTren = "SELECT DATE(created_at) as tanggal, sentimen, COUNT(*) as jumlah 
              FROM kliping_berita $whereClause 
              GROUP BY DATE(created_at), sentimen 
              ORDER BY tanggal ASC";
$resultTren = mysqli_query($koneksi, $queryTren);
$trenSentimen = [];

while ($row = mysqli_fetch_assoc($resultTren)) {
    $tanggal = $row['tanggal'];
    $sentimen = strtolower(trim($row['sentimen']));
    $jumlah = (int)$row['jumlah'];

    if (!isset($trenSentimen[$tanggal])) {
        $trenSentimen[$tanggal] = ['positif' => 0, 'netral' => 0, 'negatif' => 0];
    }
    
    if (array_key_exists($sentimen, $trenSentimen[$tanggal])) {
        $trenSentimen[$tanggal][$sentimen] = $jumlah;
    }
}

// Format ulang data tren agar mudah dibaca Flutter
$formattedTren = [];
foreach ($trenSentimen as $tanggal => $data) {
    $formattedTren[] = [
        'tanggal' => $tanggal,
        'positif' => $data['positif'],
        'netral' => $data['netral'],
        'negatif' => $data['negatif']
    ];
}

$response = [
    'status' => 'sukses',
    'distribusi' => $distribusiKategori,
    'tren' => $formattedTren
];

header('Content-Type: application/json');
echo json_encode($response);
?>
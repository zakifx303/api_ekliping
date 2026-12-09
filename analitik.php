<?php
// Lokasi: D:\software\laragon\www\api_ekliping\analitik.php
include 'koneksi.php';

$startDate = $_GET['start_date'] ?? '';
$endDate   = $_GET['end_date'] ?? '';

// Lapis 1: hanya terima tanggal berformat YYYY-MM-DD (contoh: 2026-12-05)
$formatTanggal = '/^\d{4}-\d{2}-\d{2}$/';

$whereClause = "";
$jenisData   = "";   // jenis isian untuk kolom ? ("ss" = dua teks)
$isiData     = [];   // isi yang akan dimasukkan ke kolom ?

if (preg_match($formatTanggal, $startDate) && preg_match($formatTanggal, $endDate)) {
    // Lapis 2: tanda ? adalah kolom kosong untuk tanggal
    $whereClause = "WHERE DATE(created_at) BETWEEN ? AND ?";
    $jenisData   = "ss";
    $isiData     = [$startDate, $endDate];
}

// Fungsi bantu: menjalankan query dengan "formulir terkunci"
function jalankanQueryAman($koneksi, $sql, $jenisData, $isiData) {
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($jenisData !== "") {
        mysqli_stmt_bind_param($stmt, $jenisData, ...$isiData);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

// 1. Data untuk Distribusi per Kategori (Bar Chart)
$queryKategori = "SELECT sentimen, COUNT(*) as jumlah FROM kliping_berita $whereClause GROUP BY sentimen";
$resultKategori = jalankanQueryAman($koneksi, $queryKategori, $jenisData, $isiData);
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
$resultTren = jalankanQueryAman($koneksi, $queryTren, $jenisData, $isiData);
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
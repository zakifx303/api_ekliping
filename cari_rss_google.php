<?php
// Lokasi: D:\software\laragon\www\api_ekliping\cari_rss_google.php
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (empty($keyword)) {
    echo json_encode(['status' => 'error', 'pesan' => 'Kata kunci tidak boleh kosong']);
    exit;
}

$keywordEncoded = urlencode($keyword);

// 1. DAFTAR URL RSS (Menyertakan kata kunci pencarian secara dinamis)
$daftarRssUrl = [
    // Sumber 1: Google News (Portal berita terkait Kemenag Babel + kata kunci)
    "https://news.google.com/rss/search?q=kemenag+bangka+belitung+{$keywordEncoded}&hl=id&gl=ID&ceid=ID:id",
    
    // Sumber 2: Khusus situs resmi Kanwil Kemenag Babel + kata kunci
    "https://news.google.com/rss/search?q=site:babel.kemenag.go.id+{$keywordEncoded}&hl=id&gl=ID&ceid=ID:id",
];

$options = array(
    'http' => array(
        'method' => "GET",
        'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"
    )
);
$context = stream_context_create($options);

$hasilPencarian = [];
$judulTampil = []; // Mencegah berita kembar muncul dari dua sumber RSS
$limitPerSumber = 10;

// 2. LOOPING: Mengunjungi setiap URL RSS
foreach ($daftarRssUrl as $rssUrl) {
    $responseXml = @file_get_contents($rssUrl, false, $context);

    if ($responseXml !== false) {
        $xml = @simplexml_load_string($responseXml);
        
        if ($xml && isset($xml->channel->item)) {
            $count = 0;
            foreach ($xml->channel->item as $item) {
                if ($count >= $limitPerSumber) break;

                $fullTitle = trim((string)$item->title);
                $cleanDescription = trim(html_entity_decode(strip_tags((string)$item->description)));
                $tanggalPublikasi = date('Y-m-d', strtotime((string)$item->pubDate));

                // 3. FILTER KATA KUNCI: Pastikan berita memuat kata yang dicari
                if (stripos($fullTitle . ' ' . $cleanDescription, $keyword) === false) {
                    continue;
                }

                // 4. FILTER DUPLIKAT ANTAR SUMBER RSS
                if (in_array(strtolower($fullTitle), $judulTampil)) {
                    continue;
                }

                // 5. FILTER DATABASE: Sembunyikan jika sudah tersimpan di beranda (kliping_berita)
                $judulAman = mysqli_real_escape_string($koneksi, $fullTitle);
                $cekDatabase = mysqli_query($koneksi, "SELECT 1 FROM kliping_berita WHERE judul = '$judulAman' LIMIT 1");
                if ($cekDatabase && mysqli_num_rows($cekDatabase) > 0) {
                    continue;
                }

                // 6. Masukkan ke keranjang hasil dengan format asli
                $hasilPencarian[] = [
                    'judul' => $fullTitle,
                    'deskripsi' => $cleanDescription,
                    'sumber' => (string)$item->link,
                    'tanggal' => $tanggalPublikasi
                ];

                $judulTampil[] = strtolower($fullTitle);
                $count++;
            }
        }
    }
}

// 7. Kirim semua hasil gabungan ke Flutter
echo json_encode([
    'status' => 'sukses',
    'total' => count($hasilPencarian),
    'data' => $hasilPencarian
]);
?>
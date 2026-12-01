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

    // Sumber 3:
    "https://babel.antaranews.com/rss/terkini.xml?keyword={$keywordEncoded}",
    // Sumber 4:
    "https://babel.antaranews.com/rss/top-news.xml?keyword={$keywordEncoded}",
    // Sumber 5:
    "https://babel.antaranews.com/rss/photo.xml?keyword={$keywordEncoded}",
    // Sumber 6:
    "https://babel.antaranews.com/rss/nasional.xml?keyword={$keywordEncoded}",
    // Sumber 7:
    "https://babel.antaranews.com/rss/mancanegara.xml?keyword={$keywordEncoded}",
    // Sumber 8:
    "https://babel.antaranews.com/rss/bangka-belitung.xml?keyword={$keywordEncoded}",
    // Sumber 9:
    "https://babel.antaranews.com/rss/pangkal-pinang.xml?keyword={$keywordEncoded}",
    // Sumber 10:
    "https://babel.antaranews.com/rss/bangka.xml?keyword={$keywordEncoded}",
    // sumber 11:
    "https://babel.antaranews.com/rss/bangka-tengah.xml?keyword={$keywordEncoded}",
    // sumber 12:
    "https://babel.antaranews.com/rss/bangka-selatan.xml?keyword={$keywordEncoded}",
    // sumber 13:
    "https://babel.antaranews.com/rss/bangka-barat.xml?keyword={$keywordEncoded}",
    // sumber 14:
    "https://babel.antaranews.com/rss/belitung.xml?keyword={$keywordEncoded}",
    // sumber 15:
    "https://babel.antaranews.com/rss/belitung-timur.xml?keyword={$keywordEncoded}",
    // sumber 16:
    "https://bangka.tribunnews.com/rss?keyword={$keywordEncoded}",

    "https://babelpos.disway.id/rss/berita-utama?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/daerah?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/pangkalpinang?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/bangka?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/bangka-tengah?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/bangka-barat?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/bangka-barat-daya?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/bangka-selatan?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/belitung?keyword={$keywordEncoded}",
    "https://babelpos.disway.id/rss/belitung-timur?keyword={$keywordEncoded}",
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
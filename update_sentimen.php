<?php
// Lokasi: D:\software\laragon\www\api_ekliping\update_sentimen.php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

// 1. Panggil file koneksi dan mesin pembersih teks
include 'koneksi.php';
include 'preprocessing.php'; 

// 2. Tangkap data JSON dari Flutter (Aplikasi mengirimkan ID Berita dan Sentimen Baru)
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['id']) || !isset($data['sentimen'])) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak lengkap']);
    exit;
}

$id_berita = (int)$data['id'];
$sentimen_baru = ucfirst(strtolower(trim($data['sentimen'])));

// Hanya terima 3 nilai sentimen yang sah, dan id harus angka positif
if ($id_berita <= 0 || !in_array($sentimen_baru, ['Positif', 'Negatif', 'Netral'], true)) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak valid']);
    exit;
} // Isinya harus: Positif, Negatif, atau Netral

// 3. Ambil teks asli dari database sebelum dilatih
$query_berita = mysqli_query($koneksi, "SELECT judul, deskripsi FROM kliping_berita WHERE id = '$id_berita'");
$berita = mysqli_fetch_assoc($query_berita);

if (!$berita) {
    echo json_encode(['status' => 'error', 'pesan' => 'Berita tidak ditemukan']);
    exit;
}

// =========================================================================
// TAHAP 1: UPDATE STATUS BERITA DI APLIKASI
// =========================================================================
$query_update = "UPDATE kliping_berita SET sentimen = '$sentimen_baru' WHERE id = '$id_berita'";
$eksekusi_update = mysqli_query($koneksi, $query_update);

if ($eksekusi_update) {
    
    // =========================================================================
    // TAHAP 2: TRAINING MESIN NAIVE BAYES (Machine Learning)
    // =========================================================================
    
    // Gabungkan judul dan deskripsi agar teksnya lebih panjang dan akurat
    $teks_mentah = $berita['judul'] . " " . $berita['deskripsi'];
    
    // Gunakan fungsi dari preprocessing.php untuk membersihkan tanda baca dan kata hubung
    $teks_bersih = bersihkanTeks($teks_mentah);
    
    // Pecah kalimat menjadi array per kata
    $array_kata = explode(" ", $teks_bersih);
    
    // Hitung jumlah masing-masing kata (Misal kata "kemenag" muncul 3x)
    $frekuensi_kata = array_count_values($array_kata);
    
    // Tentukan nama kolom di tabel bayes_kata (positif / negatif / netral)
    $kolom_target = strtolower($sentimen_baru); 
    
    // Mulai proses memasukkan ke memori otak AI
    if (in_array($kolom_target, ['positif', 'negatif', 'netral'])) {
        foreach ($frekuensi_kata as $kata => $jumlah_muncul) {
            if (trim($kata) == "") continue; // Lewati jika ada spasi kosong
            
            $kata_aman = mysqli_real_escape_string($koneksi, $kata);
            
            // JURUS RAHASIA MYSQL: INSERT ON DUPLICATE KEY UPDATE
            // Inilah alasan kita membuat kolom kata menjadi UNIQUE!
            // Artinya: "Coba masukkan kata baru. Tapi kalau kata ini SUDAH ADA di tabel, 
            // jangan error, cukup tambahkan saja angkanya!"
            $query_bayes = "INSERT INTO bayes_kata (kata, $kolom_target) 
                            VALUES ('$kata_aman', $jumlah_muncul) 
                            ON DUPLICATE KEY UPDATE $kolom_target = $kolom_target + $jumlah_muncul";
            
            mysqli_query($koneksi, $query_bayes);
        }
    }
    
    echo json_encode(['status' => 'sukses', 'pesan' => 'Sentimen diperbarui dan Mesin AI berhasil belajar!']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal mengubah sentimen: ' . mysqli_error($koneksi)]);
}
?>
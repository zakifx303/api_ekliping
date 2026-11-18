<?php
// Lokasi: D:\software\laragon\www\api_ekliping\preprocessing.php

function bersihkanTeks($teks) {
    // 1. Case Folding: Mengubah seluruh huruf menjadi huruf kecil
    $teks = strtolower($teks);

    // 2. Cleansing: Menghapus tanda baca, angka, emoji, dan karakter khusus.
    // Regex '/[^a-z\s]/' artinya: "Buang semua karakter KECUALI huruf a-z dan spasi (\s)"
    $teks = preg_replace('/[^a-z\s]/', ' ', $teks);

    // 3. Daftar Stopwords (Kata hubung/umum yang tidak memiliki nilai sentimen)
    // Anda bisa menambahkan kata lain ke dalam daftar ini seiring berjalannya waktu
    $stopwords = [
        "yang", "di", "ke", "dari", "pada", "dalam", "untuk", "dengan", 
        "ini", "itu", "dan", "atau", "juga", "sebagai", "adalah", "bahwa",
        "oleh", "saat", "setelah", "karena", "sehingga", "namun", "akan",
        "bisa", "dapat", "telah", "sudah", "belum", "tidak", "ada", "hal",
        "kepada", "tentang", "bagi", "serta", "mereka", "kita", "kami", "saya",
        "menjadi", "lebih", "paling", "sangat", "sebuah", "suatu", "seperti"
    ];

    // 4. Tokenizing: Memecah kalimat panjang menjadi array per kata berdasarkan spasi
    $kata_array = explode(" ", $teks);
    
    $kata_bersih = [];
    
    // 5. Filtering (Stopword Removal): Memilah kata
    foreach ($kata_array as $kata) {
        $kata = trim($kata); // Hapus spasi berlebih di awal/akhir kata
        
        // Jika kata tidak kosong dan BUKAN termasuk kata hubung (stopword)
        if ($kata != "" && !in_array($kata, $stopwords)) {
            $kata_bersih[] = $kata;
        }
    }

    // 6. Menggabungkan kembali kata-kata yang sudah bersih menjadi satu string
    return implode(" ", $kata_bersih);
}

// =========================================================================
// BAGIAN PENGUJIAN (Silakan hapus atau jadikan komentar '//' jika sudah selesai diuji)
// =========================================================================
if (isset($_GET['test_kalimat'])) {
    $kalimatKotor = $_GET['test_kalimat'];
    $kalimatBersih = bersihkanTeks($kalimatKotor);
    
    echo "<b>Kalimat Asli:</b> <br>" . $kalimatKotor . "<br><br>";
    echo "<b>Hasil Preprocessing:</b> <br>" . $kalimatBersih;
}
?>
<?php
// Lokasi: D:\software\laragon\www\api_ekliping\tentukan_kategori.php
//
// TUJUAN FILE INI:
// Menebak kategori sebuah berita (Prestasi / Pendidikan / Agama / Umum)
// hanya dengan membaca kata-kata di judul dan deskripsinya.
//
// CARA KERJA (seperti petugas pos membaca alamat):
// - Petugas punya daftar contekan kata kunci untuk tiap kategori.
// - Dia mengecek kategori dari yang PALING SPESIFIK dulu:
//   Prestasi -> Pendidikan -> Agama.
// - Kategori pertama yang kata kuncinya ketemu, langsung dipilih.
// - Kalau tidak ada yang cocok sama sekali, jawabannya "Umum".

function tentukanKategori($teks) {

    // ---------------------------------------------------------------
    // DAFTAR CONTEKAN (boleh kamu tambah/kurangi sendiri kapan saja)
    //
    // 'kata'      = dicocokkan dari AWAL kata.
    //               Contoh: 'guru' juga cocok dengan "gurunya".
    // 'singkatan' = harus SAMA PERSIS satu kata utuh.
    //               Contoh: 'kua' hanya cocok dengan "KUA", bukan "kuat".
    //
    // URUTAN DI BAWAH PENTING: yang paling atas dicek paling dulu.
    // ---------------------------------------------------------------
    $aturan = [
        'Prestasi' => [
            'kata' => [
                'juara', 'lomba', 'penghargaan', 'medali', 'prestasi',
                'berprestasi', 'olimpiade', 'kompetisi'
            ],
            'singkatan' => ['mtq']
        ],
        'Pendidikan' => [
            'kata' => [
                'madrasah', 'sekolah', 'guru', 'siswa', 'siswi', 'santri',
                'mahasiswa', 'kampus', 'prodi', 'beasiswa', 'kurikulum',
                'pesantren', 'pendidikan', 'pelajar', 'kuliah', 'dosen'
            ],
            'singkatan' => ['ptkin', 'uin', 'iain', 'stain']
        ],
        'Berita Agama' => [
            'kata' => [
                'haji', 'umrah', 'jemaah', 'jamaah', 'nikah', 'menikah',
                'pernikahan', 'zakat', 'wakaf', 'penyuluh', 'masjid',
                'halal', 'ramadan', 'ramadhan', 'ibadah', 'kerukunan',
                'khutbah', 'idul', 'gereja', 'pura', 'vihara'
            ],
            'singkatan' => ['kua']
        ]
        // Catatan: kata "agama" sengaja TIDAK dimasukkan, karena hampir
        // semua berita berisi "Kementerian Agama" dan nanti semuanya
        // salah masuk kategori Agama.
    ];

    // ---------------------------------------------------------------
    // MERAPIKAN TEKS DULU
    // - semua huruf dijadikan huruf kecil
    // - tanda baca dan angka dibuang
    // - diberi spasi di depan dan belakang supaya pencocokan kata rapi
    // ---------------------------------------------------------------
    $teks = strtolower($teks);
    $teks = preg_replace('/[^a-z\s]/', ' ', $teks);
    $teks = ' ' . preg_replace('/\s+/', ' ', $teks) . ' ';

    // ---------------------------------------------------------------
    // MENCOCOKKAN DENGAN DAFTAR CONTEKAN
    // ---------------------------------------------------------------
    foreach ($aturan as $namaKategori => $isi) {

        // Cek kata yang cukup cocok dari awal kata
        foreach ($isi['kata'] as $kata) {
            if (strpos($teks, ' ' . $kata) !== false) {
                return $namaKategori;
            }
        }

        // Cek singkatan yang harus persis satu kata utuh
        foreach ($isi['singkatan'] as $singkatan) {
            if (strpos($teks, ' ' . $singkatan . ' ') !== false) {
                return $namaKategori;
            }
        }
    }

    // Tidak ada kata yang cocok -> kotak cadangan
    return 'Umum';
}

// =========================================================================
// BAGIAN PENGUJIAN (hapus bagian ini kalau sudah selesai diuji)
// Cara pakai: buka di browser
//   http://localhost/api_ekliping/tentukan_kategori.php?uji=Daftar Nikah Digital
// Bagian ini HANYA jalan kalau file ini dibuka langsung, bukan saat
// dipanggil oleh file lain (misalnya simpan_berita_internet.php).
// =========================================================================
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__) && isset($_GET['uji'])) {
    $judulUji = $_GET['uji'];
    echo "<b>Judul:</b> " . htmlspecialchars($judulUji) . "<br>";
    echo "<b>Kategori tebakan:</b> " . tentukanKategori($judulUji);
}
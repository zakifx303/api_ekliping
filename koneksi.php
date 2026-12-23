<?php
// Lokasi file: koneksi.php

require_once __DIR__ . '/security_headers.php';

// Agar perintah database yang gagal tidak membuat program berhenti mendadak
// (penting di PHP 8.1 ke atas, yang biasanya dipakai hosting)
mysqli_report(MYSQLI_REPORT_OFF);

// Data rahasia dibaca dari konfigurasi.php (tidak ikut ke GitHub)
$konfig = require __DIR__ . '/konfigurasi.php';

$koneksi = mysqli_connect($konfig['host'], $konfig['user'], $konfig['pass'], $konfig['db']);

if (!$koneksi) {
    error_log("Koneksi database gagal: " . mysqli_connect_error());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'pesan' => 'Server sedang bermasalah. Coba lagi nanti.']);
    exit;
}
?>
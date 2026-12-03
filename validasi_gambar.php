<?php
// Lokasi: D:\software\laragon\www\api_ekliping\validasi_gambar.php
//
// TUJUAN: memeriksa file yang diunggah. Hanya gambar asli (JPG, PNG, WEBP)
// yang boleh masuk ke folder uploads.

function simpanGambarAman($berkas, $folder = 'uploads/') {

    $batasUkuran = 5 * 1024 * 1024; // maksimal 5 MB

    // 1. Pastikan upload-nya sendiri tidak bermasalah
    if ($berkas['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'pesan' => 'Upload gambar gagal. Silakan coba lagi.'];
    }

    // 2. Cek ukuran file
    if ($berkas['size'] > $batasUkuran) {
        return ['ok' => false, 'pesan' => 'Ukuran gambar maksimal 5 MB.'];
    }

    // 3. Cek jenis file dari ISINYA, bukan dari nama file
    //    (nama file gampang dipalsukan, isi file tidak)
    $pemeriksa = new finfo(FILEINFO_MIME_TYPE);
    $jenis     = $pemeriksa->file($berkas['tmp_name']);

    // Daftar yang diizinkan, beserta akhiran nama file yang kita tentukan SENDIRI
    $diizinkan = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($diizinkan[$jenis])) {
        return ['ok' => false, 'pesan' => 'Hanya gambar JPG, PNG, atau WEBP yang diizinkan.'];
    }

    // 4. Pastikan file ini benar-benar bisa dibaca sebagai gambar
    if (@getimagesize($berkas['tmp_name']) === false) {
        return ['ok' => false, 'pesan' => 'File yang diunggah bukan gambar yang valid.'];
    }

    // 5. Buat folder uploads jika belum ada
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    // 6. Beri nama baru yang acak. Akhiran (ekstensi) dipilih oleh kita,
    //    bukan dari nama asli file kiriman user.
    $namaBaru = time() . '_' . bin2hex(random_bytes(8)) . '.' . $diizinkan[$jenis];

    if (!move_uploaded_file($berkas['tmp_name'], $folder . $namaBaru)) {
        return ['ok' => false, 'pesan' => 'Gagal menyimpan gambar di server.'];
    }

    return ['ok' => true, 'nama' => $namaBaru];
}
?>
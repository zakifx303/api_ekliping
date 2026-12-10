API (Application Programming Interface) App E-Kliping untuk menghubungkan Frontend E-Kliping dengan Database.

Endpoint `api_tambah_user.php` hanya membuat akun setelah menerima `admin_username=admin` dan password admin yang cocok dengan hash di tabel `users`. Form aplikasi meminta password admin setiap kali akun dibuat; jangan menaruh password admin di aplikasi. Jika akun admin belum tersedia, buat akun admin secara manual melalui proses administrasi database yang tepercaya.

Endpoint `filter_kliping.php` dan `api_analitik.php` memvalidasi tanggal `YYYY-MM-DD` dan menggunakan prepared statements untuk parameter tanggal. Gunakan HTTPS saat API diakses melalui jaringan agar password admin tidak dikirim sebagai teks biasa.

<?php
// Lokasi: D:\software\laragon\www\api_ekliping\inject_dataset.php

include 'koneksi.php';
include 'preprocessing.php'; // Wajib dipanggil agar teks dibersihkan dulu

echo "<h2>Memulai Proses Injeksi Dataset AI...</h2>";

// 1. SIAPKAN DATA LATIH MASSAL (Bisa puluhan atau ratusan kalimat)
// Format: ['teks' => 'kalimat beritanya', 'sentimen' => 'positif/negatif/netral']
$dataset = [
    // --- CONTOH DATA NEGATIF (Sangat penting untuk menyeimbangkan otak AI Anda) ---
    ['teks' => 'Pelayanan kemenag sangat lambat dan mengecewakan masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Terjadi pungli dan korupsi dana bantuan di kantor wilayah', 'sentimen' => 'negatif'],
    ['teks' => 'Jadwal keberangkatan haji batal dan tertunda, jemaah protes keras', 'sentimen' => 'negatif'],
    ['teks' => 'Sistem aplikasi sering error dan tidak bisa diakses sama sekali', 'sentimen' => 'negatif'],
    ['teks' => 'Kinerja pegawai dinilai buruk dan banyak pelanggaran disiplin', 'sentimen' => 'negatif'],
    ['teks' => 'Masyarakat Keluhkan Lambatnya Pelayanan Administrasi di Kantor Pemerintahan', 'sentimen' => 'negatif'],
    ['teks' => 'Dugaan Penyalahgunaan Anggaran Kembali Mencoreng Citra Pejabat Daerah', 'sentimen' => 'negatif'],
    ['teks' => 'Warga Kecewa, Janji Pembangunan Infrastruktur Tak Kunjung Terwujud', 'sentimen' => 'negatif'],
    ['teks' => 'Buruknya Pelayanan Publik Picu Kekecewaan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Proyek Pemerintah Terbengkalai, Anggaran Negara Terancam Terbuang Sia-sia', 'sentimen' => 'negatif'],
    ['teks' => 'Masyarakat Protes Akibat Rumitnya Prosedur Pengurusan Dokumen', 'sentimen' => 'negatif'],
    ['teks' => 'Minim Pengawasan, Sejumlah Program Pemerintah Dinilai Tidak Tepat Sasaran', 'sentimen' => 'negatif'],
    ['teks' => 'Keluhan Warga Tak Ditanggapi, Kepercayaan terhadap Pemerintah Menurun', 'sentimen' => 'negatif'],
    ['teks' => 'Dugaan Pungutan Liar dalam Pelayanan Publik Meresahkan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Kinerja Pejabat Daerah Dikritik Akibat Lambannya Penanganan Masalah Warga', 'sentimen' => 'negatif'],

    ['teks' => 'Harga Kebutuhan Pokok Melonjak, Masyarakat Semakin Terbebani', 'sentimen' => 'negatif'],
    ['teks' => 'Daya Beli Masyarakat Menurun di Tengah Kenaikan Harga Barang', 'sentimen' => 'negatif'],
    ['teks' => 'Gelombang PHK Mengancam Pekerja di Berbagai Sektor Industri', 'sentimen' => 'negatif'],
    ['teks' => 'Harga Bahan Bakar Naik, Biaya Transportasi Ikut Membengkak', 'sentimen' => 'negatif'],
    ['teks' => 'Pelaku UMKM Mengeluhkan Penurunan Penjualan dan Sepinya Pembeli', 'sentimen' => 'negatif'],
    ['teks' => 'Utang Perusahaan Membengkak, Masa Depan Ribuan Pekerja Terancam', 'sentimen' => 'negatif'],
    ['teks' => 'Nilai Mata Uang Melemah, Tekanan Ekonomi Semakin Meningkat', 'sentimen' => 'negatif'],
    ['teks' => 'Sejumlah Toko Terpaksa Tutup Akibat Penurunan Pendapatan', 'sentimen' => 'negatif'],
    ['teks' => 'Investasi Merosot, Pertumbuhan Ekonomi Daerah Terhambat', 'sentimen' => 'negatif'],
    ['teks' => 'Harga Bahan Pangan Tidak Stabil, Pedagang dan Konsumen Sama-Sama Merugi', 'sentimen' => 'negatif'],

    ['teks' => 'Fasilitas Sekolah Rusak, Siswa Terpaksa Belajar dalam Kondisi Tidak Layak', 'sentimen' => 'negatif'],
    ['teks' => 'Biaya Pendidikan Terus Meningkat, Orang Tua Mengeluhkan Beban Pengeluaran', 'sentimen' => 'negatif'],
    ['teks' => 'Kasus Perundungan di Sekolah Kembali Menimbulkan Kekhawatiran', 'sentimen' => 'negatif'],
    ['teks' => 'Kekurangan Tenaga Pengajar Menghambat Kualitas Pendidikan di Daerah', 'sentimen' => 'negatif'],
    ['teks' => 'Siswa Keluhkan Minimnya Fasilitas dan Sarana Pembelajaran', 'sentimen' => 'negatif'],
    ['teks' => 'Dana Pendidikan Diduga Tidak Dikelola Secara Transparan', 'sentimen' => 'negatif'],
    ['teks' => 'Sejumlah Sekolah Terpencil Masih Kesulitan Mendapatkan Akses Internet', 'sentimen' => 'negatif'],
    ['teks' => 'Ketimpangan Pendidikan Antardaerah Semakin Memprihatinkan', 'sentimen' => 'negatif'],
    ['teks' => 'Tingginya Angka Putus Sekolah Menjadi Persoalan Serius', 'sentimen' => 'negatif'],
    ['teks' => 'Kualitas Pembelajaran Menurun, Orang Tua Soroti Kinerja Sekolah', 'sentimen' => 'negatif'],

    ['teks' => 'Pencemaran Sungai Semakin Parah, Warga Kesulitan Mendapatkan Air Bersih', 'sentimen' => 'negatif'],
    ['teks' => 'Sampah Menumpuk di Permukiman, Bau Busuk Ganggu Aktivitas Warga', 'sentimen' => 'negatif'],
    ['teks' => 'Penebangan Hutan Ilegal Memicu Kerusakan Ekosistem', 'sentimen' => 'negatif'],
    ['teks' => 'Banjir Melanda Permukiman, Ratusan Warga Terpaksa Mengungsi', 'sentimen' => 'negatif'],
    ['teks' => 'Kebakaran Hutan Menyebabkan Kabut Asap dan Gangguan Kesehatan', 'sentimen' => 'negatif'],
    ['teks' => 'Abrasi Pantai Semakin Mengkhawatirkan, Rumah Warga Terancam Rusak', 'sentimen' => 'negatif'],
    ['teks' => 'Limbah Industri Diduga Mencemari Lingkungan Permukiman', 'sentimen' => 'negatif'],
    ['teks' => 'Kekeringan Berkepanjangan Membuat Petani Mengalami Gagal Panen', 'sentimen' => 'negatif'],
    ['teks' => 'Kerusakan Terumbu Karang Mengancam Kehidupan Nelayan', 'sentimen' => 'negatif'],
    ['teks' => 'Pengelolaan Sampah Buruk, Lingkungan Perkotaan Semakin Kumuh', 'sentimen' => 'negatif'],

    ['teks' => 'Kasus Pencurian Kendaraan Bermotor Meningkat, Warga Resah', 'sentimen' => 'negatif'],
    ['teks' => 'Penipuan Online Merugikan Masyarakat hingga Puluhan Juta Rupiah', 'sentimen' => 'negatif'],
    ['teks' => 'Aksi Kekerasan di Ruang Publik Menimbulkan Kekhawatiran Warga', 'sentimen' => 'negatif'],
    ['teks' => 'Maraknya Peredaran Narkoba Mengancam Generasi Muda', 'sentimen' => 'negatif'],
    ['teks' => 'Pelaku Kejahatan Membuat Warga Takut Beraktivitas pada Malam Hari', 'sentimen' => 'negatif'],
    ['teks' => 'Kasus Pembobolan Rumah Kembali Terjadi, Keamanan Lingkungan Dipertanyakan', 'sentimen' => 'negatif'],
    ['teks' => 'Penipuan Berkedok Investasi Rugikan Banyak Korban', 'sentimen' => 'negatif'],
    ['teks' => 'Tawuran Antarkelompok Ganggu Ketertiban dan Keamanan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Perundungan Siber Semakin Marak dan Meresahkan Pengguna Media Sosial', 'sentimen' => 'negatif'],
    ['teks' => 'Lemahnya Pengawasan Keamanan Memicu Kekhawatiran Masyarakat', 'sentimen' => 'negatif'],

    ['teks' => 'Pasien Keluhkan Antrean Panjang di Rumah Sakit', 'sentimen' => 'negatif'],
    ['teks' => 'Keterbatasan Fasilitas Kesehatan Hambat Pelayanan bagi Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Harga Obat Melambung, Pasien Kesulitan Mendapatkan Pengobatan', 'sentimen' => 'negatif'],
    ['teks' => 'Kekurangan Tenaga Medis Membuat Pelayanan Kesehatan Tidak Maksimal', 'sentimen' => 'negatif'],
    ['teks' => 'Kasus Penyakit Menular Meningkat, Masyarakat Diminta Lebih Waspada', 'sentimen' => 'negatif'],
    ['teks' => 'Pasien Mengeluhkan Buruknya Pelayanan di Fasilitas Kesehatan', 'sentimen' => 'negatif'],
    ['teks' => 'Distribusi Obat Terhambat, Sejumlah Pasien Terancam Tidak Mendapatkan Perawatan', 'sentimen' => 'negatif'],
    ['teks' => 'Polusi Udara Memicu Peningkatan Keluhan Gangguan Pernapasan', 'sentimen' => 'negatif'],
    ['teks' => 'Minimnya Fasilitas Puskesmas Menyulitkan Warga di Daerah Terpencil', 'sentimen' => 'negatif'],
    ['teks' => 'Biaya Perawatan Rumah Sakit Dinilai Semakin Memberatkan Masyarakat', 'sentimen' => 'negatif'],

    ['teks' => 'Jalan Rusak Parah Membahayakan Pengendara dan Pengguna Jalan', 'sentimen' => 'negatif'],
    ['teks' => 'Proyek Perbaikan Jalan Mangkrak, Warga Keluhkan Akses Transportasi', 'sentimen' => 'negatif'],
    ['teks' => 'Kemacetan Panjang Terjadi Akibat Buruknya Pengaturan Lalu Lintas', 'sentimen' => 'negatif'],
    ['teks' => 'Jembatan Rusak Belum Diperbaiki, Aktivitas Warga Terganggu', 'sentimen' => 'negatif'],
    ['teks' => 'Lampu Penerangan Jalan Mati, Pengendara Khawatir Terjadi Kecelakaan', 'sentimen' => 'negatif'],
    ['teks' => 'Transportasi Umum Tidak Memadai, Penumpang Mengeluhkan Pelayanan', 'sentimen' => 'negatif'],
    ['teks' => 'Lubang di Jalan Memicu Kecelakaan dan Kerugian bagi Pengendara', 'sentimen' => 'negatif'],
    ['teks' => 'Keterlambatan Transportasi Umum Membuat Penumpang Kecewa', 'sentimen' => 'negatif'],
    ['teks' => 'Genangan Air Merusak Jalan dan Menghambat Aktivitas Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Pembangunan Infrastruktur Dinilai Lambat dan Tidak Sesuai Harapan', 'sentimen' => 'negatif'],

    ['teks' => 'Angka Pengangguran Meningkat, Kesempatan Kerja Semakin Sulit Didapatkan', 'sentimen' => 'negatif'],
    ['teks' => 'Kemiskinan Masih Menjadi Persoalan Serius di Sejumlah Wilayah', 'sentimen' => 'negatif'],
    ['teks' => 'Bantuan Sosial Tidak Merata, Warga Miskin Mengeluhkan Ketidakadilan', 'sentimen' => 'negatif'],
    ['teks' => 'Konflik Antarwarga Mengganggu Keharmonisan Lingkungan', 'sentimen' => 'negatif'],
    ['teks' => 'Ketimpangan Sosial Semakin Terlihat di Tengah Kehidupan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Harga Tempat Tinggal Melambung, Masyarakat Berpenghasilan Rendah Terbebani', 'sentimen' => 'negatif'],
    ['teks' => 'Anak Jalanan Semakin Banyak, Penanganan Masalah Sosial Dipertanyakan', 'sentimen' => 'negatif'],
    ['teks' => 'Minimnya Lapangan Kerja Membuat Banyak Lulusan Kesulitan Mendapatkan Pekerjaan', 'sentimen' => 'negatif'],
    ['teks' => 'Masyarakat Keluhkan Kurangnya Kepedulian terhadap Kelompok Rentan', 'sentimen' => 'negatif'],
    ['teks' => 'Perselisihan Sosial Memicu Ketegangan di Tengah Kehidupan Warga', 'sentimen' => 'negatif'],

    ['teks' => 'Kebocoran Data Pribadi Kembali Mengancam Keamanan Pengguna Internet', 'sentimen' => 'negatif'],
    ['teks' => 'Maraknya Berita Hoaks Menimbulkan Keresahan di Kalangan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Penipuan Digital Semakin Canggih, Banyak Pengguna Kehilangan Uang', 'sentimen' => 'negatif'],
    ['teks' => 'Gangguan Jaringan Internet Menghambat Aktivitas dan Pekerjaan Masyarakat', 'sentimen' => 'negatif'],
    ['teks' => 'Penyalahgunaan Media Sosial Memicu Konflik dan Perpecahan', 'sentimen' => 'negatif'],
    ['teks' => 'Serangan Siber Mengancam Keamanan Sistem Informasi Perusahaan', 'sentimen' => 'negatif'],
    ['teks' => 'Akun Media Sosial Diretas, Pengguna Kehilangan Akses dan Data Pribadi', 'sentimen' => 'negatif'],
    ['teks' => 'Konten Provokatif di Internet Memicu Perselisihan Antarwarganet', 'sentimen' => 'negatif'],
    ['teks' => 'Ketergantungan Gadget Berdampak Buruk terhadap Produktivitas Pelajar', 'sentimen' => 'negatif'],
    ['teks' => 'Layanan Digital Bermasalah, Pengguna Mengeluhkan Gangguan Berkepanjangan', 'sentimen' => 'negatif'],

    ['teks' => 'Kekalahan Beruntun Membuat Performa Tim Semakin Dipertanyakan', 'sentimen' => 'negatif'],
    ['teks' => 'Fasilitas Olahraga Rusak, Atlet Kesulitan Menjalani Latihan', 'sentimen' => 'negatif'],
    ['teks' => 'Penyelenggaraan Kompetisi Buruk, Penonton Kecewa dengan Pelayanan', 'sentimen' => 'negatif'],
    ['teks' => 'Jumlah Wisatawan Menurun Akibat Kurangnya Promosi dan Fasilitas', 'sentimen' => 'negatif'],
    ['teks' => 'Destinasi Wisata Kotor, Pengunjung Mengeluhkan Minimnya Kebersihan', 'sentimen' => 'negatif'],
    ['teks' => 'Harga Tiket Wisata Melonjak, Pengunjung Merasa Dirugikan', 'sentimen' => 'negatif'],
    ['teks' => 'Kerusakan Fasilitas Wisata Mengurangi Kenyamanan Pengunjung', 'sentimen' => 'negatif'],
    ['teks' => 'Minimnya Perhatian Pemerintah Mengancam Kelestarian Budaya Lokal', 'sentimen' => 'negatif'],
    ['teks' => 'Penataan Kawasan Wisata Buruk, Pedagang dan Pengunjung Mengeluhkan Kondisi Lokasi', 'sentimen' => 'negatif'],
    ['teks' => 'Pembatalan Acara Budaya Secara Mendadak Mengecewakan Masyarakat', 'sentimen' => 'negatif'],

    // --- CONTOH DATA POSITIF ---
    ['teks' => 'Kemenag Babel sukses menyelenggarakan program beasiswa santri berprestasi', 'sentimen' => 'positif'],
    ['teks' => 'Alhamdulillah, pelayanan haji tahun ini sangat memuaskan dan lancar', 'sentimen' => 'positif'],
    ['teks' => 'Inovasi aplikasi e-kliping ini sangat membantu dan cepat', 'sentimen' => 'positif'],

    ['teks' => 'Pemerintah Daerah Berhasil Meningkatkan Kualitas Pelayanan Publik bagi Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Kementerian Agama Raih Penghargaan atas Peningkatan Kualitas Pelayanan Publik', 'sentimen' => 'positif'],
    ['teks' => 'Program Digitalisasi Pemerintahan Permudah Masyarakat Mengakses Layanan Administrasi', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Daerah Berhasil Menyelesaikan Pembangunan Infrastruktur Tepat Waktu', 'sentimen' => 'positif'],
    ['teks' => 'Inovasi Pelayanan Publik Tingkatkan Kepuasan Masyarakat terhadap Pemerintah', 'sentimen' => 'positif'],
    ['teks' => 'Kolaborasi Antarinstansi Berhasil Meningkatkan Efektivitas Program Pemerintahan', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Berikan Penghargaan kepada Aparatur Berprestasi dan Berdedikasi', 'sentimen' => 'positif'],
    ['teks' => 'Transparansi Pengelolaan Anggaran Tingkatkan Kepercayaan Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Pelayanan Administrasi Kependudukan Kini Semakin Cepat dan Mudah Diakses', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Daerah Sukses Melaksanakan Program Pembangunan Berkelanjutan', 'sentimen' => 'positif'],

    ['teks' => 'Pertumbuhan Ekonomi Daerah Meningkat Berkat Perkembangan Sektor UMKM', 'sentimen' => 'positif'],
    ['teks' => 'Produk UMKM Lokal Berhasil Menembus Pasar Nasional dan Internasional', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Berikan Dukungan Modal untuk Meningkatkan Produktivitas Pelaku UMKM', 'sentimen' => 'positif'],
    ['teks' => 'Investasi Meningkat, Peluang Lapangan Kerja Baru Semakin Terbuka', 'sentimen' => 'positif'],
    ['teks' => 'Penjualan Produk Lokal Mengalami Peningkatan Signifikan Sepanjang Tahun', 'sentimen' => 'positif'],
    ['teks' => 'Pelaku Usaha Mikro Berhasil Mengembangkan Bisnis Melalui Pemasaran Digital', 'sentimen' => 'positif'],
    ['teks' => 'Stabilitas Harga Kebutuhan Pokok Memberikan Dampak Positif bagi Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Ekspor Produk Unggulan Daerah Meningkat dan Perluas Pasar Internasional', 'sentimen' => 'positif'],
    ['teks' => 'Program Pelatihan Kewirausahaan Berhasil Melahirkan Pengusaha Muda', 'sentimen' => 'positif'],
    ['teks' => 'Pertumbuhan Industri Kreatif Membuka Peluang Ekonomi Baru bagi Masyarakat', 'sentimen' => 'positif'],

    ['teks' => 'Prestasi Siswa Indonesia Mengharumkan Nama Bangsa di Kompetisi Internasional', 'sentimen' => 'positif'],
    ['teks' => 'Sekolah Berhasil Meningkatkan Prestasi Akademik dan Nonakademik Siswa', 'sentimen' => 'positif'],
    ['teks' => 'Program Beasiswa Membuka Kesempatan Pendidikan bagi Siswa Berprestasi', 'sentimen' => 'positif'],
    ['teks' => 'Universitas Raih Penghargaan atas Inovasi Penelitian Bidang Teknologi', 'sentimen' => 'positif'],
    ['teks' => 'Digitalisasi Pembelajaran Tingkatkan Kreativitas dan Kemampuan Siswa', 'sentimen' => 'positif'],
    ['teks' => 'Guru Berprestasi Raih Penghargaan dalam Ajang Kompetisi Pendidikan Nasional', 'sentimen' => 'positif'],
    ['teks' => 'Pembangunan Fasilitas Sekolah Baru Tingkatkan Kenyamanan Kegiatan Belajar', 'sentimen' => 'positif'],
    ['teks' => 'Mahasiswa Berhasil Menciptakan Inovasi Teknologi untuk Membantu Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Program Literasi Sekolah Berhasil Meningkatkan Minat Baca Peserta Didik', 'sentimen' => 'positif'],
    ['teks' => 'Kerja Sama Universitas dengan Industri Perluas Peluang Karier Lulusan', 'sentimen' => 'positif'],

    ['teks' => 'Program Penghijauan Berhasil Meningkatkan Kualitas Lingkungan Perkotaan', 'sentimen' => 'positif'],
    ['teks' => 'Masyarakat Bersama Pemerintah Berhasil Membersihkan Kawasan Pantai', 'sentimen' => 'positif'],
    ['teks' => 'Konservasi Hutan Mangrove Berhasil Memulihkan Ekosistem Pesisir', 'sentimen' => 'positif'],
    ['teks' => 'Kesadaran Masyarakat terhadap Pengelolaan Sampah Semakin Meningkat', 'sentimen' => 'positif'],
    ['teks' => 'Program Pelestarian Lingkungan Berhasil Melibatkan Ribuan Relawan', 'sentimen' => 'positif'],
    ['teks' => 'Penggunaan Energi Terbarukan Mendukung Pengembangan Lingkungan Berkelanjutan', 'sentimen' => 'positif'],
    ['teks' => 'Hutan Lindung Berhasil Dipulihkan Melalui Program Rehabilitasi Ekosistem', 'sentimen' => 'positif'],
    ['teks' => 'Inovasi Pengolahan Sampah Menghasilkan Produk Bernilai Ekonomis', 'sentimen' => 'positif'],
    ['teks' => 'Program Penanaman Pohon Berhasil Meningkatkan Ruang Terbuka Hijau', 'sentimen' => 'positif'],
    ['teks' => 'Masyarakat Berhasil Mengembangkan Program Desa Ramah Lingkungan', 'sentimen' => 'positif'],

    ['teks' => 'Kepolisian Berhasil Mengungkap Kasus Kejahatan dan Mengamankan Pelaku', 'sentimen' => 'positif'],
    ['teks' => 'Program Keamanan Lingkungan Berhasil Menurunkan Angka Kriminalitas', 'sentimen' => 'positif'],
    ['teks' => 'Kerja Sama Polisi dan Masyarakat Berhasil Menciptakan Lingkungan Aman', 'sentimen' => 'positif'],
    ['teks' => 'Kepolisian Berhasil Menggagalkan Peredaran Narkoba di Wilayah Perkotaan', 'sentimen' => 'positif'],
    ['teks' => 'Program Edukasi Keamanan Digital Tingkatkan Kesadaran Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Patroli Rutin Berhasil Meningkatkan Keamanan di Kawasan Permukiman', 'sentimen' => 'positif'],
    ['teks' => 'Polda Raih Penghargaan atas Keberhasilan Menjaga Ketertiban Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Program Pencegahan Perundungan Berhasil Menciptakan Lingkungan Sekolah Aman', 'sentimen' => 'positif'],
    ['teks' => 'Masyarakat Apresiasi Kinerja Petugas dalam Menjaga Keamanan Lingkungan', 'sentimen' => 'positif'],
    ['teks' => 'Operasi Keselamatan Berhasil Meningkatkan Kesadaran Berlalu Lintas', 'sentimen' => 'positif'],

    ['teks' => 'Program Pemeriksaan Kesehatan Gratis Disambut Antusias oleh Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Pelayanan Rumah Sakit Semakin Berkualitas Berkat Peningkatan Fasilitas Medis', 'sentimen' => 'positif'],
    ['teks' => 'Program Imunisasi Berhasil Meningkatkan Perlindungan Kesehatan Anak', 'sentimen' => 'positif'],
    ['teks' => 'Tenaga Medis Raih Penghargaan atas Dedikasi dalam Melayani Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Puskesmas Hadirkan Inovasi Pelayanan Kesehatan yang Lebih Mudah Diakses', 'sentimen' => 'positif'],
    ['teks' => 'Kampanye Hidup Sehat Berhasil Meningkatkan Kesadaran Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Pembangunan Fasilitas Kesehatan Baru Perluas Akses Pelayanan Medis', 'sentimen' => 'positif'],
    ['teks' => 'Program Posyandu Berhasil Meningkatkan Pemantauan Kesehatan Balita', 'sentimen' => 'positif'],
    ['teks' => 'Inovasi Teknologi Medis Permudah Proses Pemeriksaan dan Diagnosis Pasien', 'sentimen' => 'positif'],
    ['teks' => 'Kerja Sama Rumah Sakit dan Pemerintah Tingkatkan Kualitas Layanan Kesehatan', 'sentimen' => 'positif'],

    ['teks' => 'Pembangunan Jalan Baru Permudah Akses Transportasi Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Jembatan Baru Berhasil Menghubungkan Wilayah yang Sebelumnya Terisolasi', 'sentimen' => 'positif'],
    ['teks' => 'Perbaikan Infrastruktur Jalan Tingkatkan Kenyamanan Pengguna Kendaraan', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Resmikan Terminal Baru dengan Fasilitas yang Lebih Modern', 'sentimen' => 'positif'],
    ['teks' => 'Transportasi Umum Kini Hadir dengan Pelayanan yang Lebih Nyaman', 'sentimen' => 'positif'],
    ['teks' => 'Pembangunan Infrastruktur Berhasil Mendorong Pertumbuhan Ekonomi Daerah', 'sentimen' => 'positif'],
    ['teks' => 'Jalur Transportasi Baru Percepat Mobilitas Masyarakat Antarkecamatan', 'sentimen' => 'positif'],
    ['teks' => 'Penerangan Jalan Umum Ditingkatkan untuk Menunjang Keamanan Pengendara', 'sentimen' => 'positif'],
    ['teks' => 'Pemerintah Berhasil Menyelesaikan Proyek Pembangunan Fasilitas Publik', 'sentimen' => 'positif'],
    ['teks' => 'Penataan Kawasan Perkotaan Ciptakan Lingkungan yang Lebih Tertib dan Nyaman', 'sentimen' => 'positif'],

    ['teks' => 'Program Bantuan Sosial Berhasil Membantu Kesejahteraan Keluarga Penerima Manfaat', 'sentimen' => 'positif'],
    ['teks' => 'Gotong Royong Warga Berhasil Menciptakan Lingkungan Permukiman yang Bersih', 'sentimen' => 'positif'],
    ['teks' => 'Program Pelatihan Kerja Berhasil Membantu Masyarakat Mendapatkan Pekerjaan', 'sentimen' => 'positif'],
    ['teks' => 'Kepedulian Masyarakat terhadap Kelompok Rentan Semakin Meningkat', 'sentimen' => 'positif'],
    ['teks' => 'Kegiatan Bakti Sosial Berhasil Menjangkau Masyarakat di Daerah Terpencil', 'sentimen' => 'positif'],
    ['teks' => 'Program Pemberdayaan Perempuan Mendorong Kemandirian Ekonomi Keluarga', 'sentimen' => 'positif'],
    ['teks' => 'Komunitas Pemuda Berhasil Mengembangkan Kegiatan Sosial yang Bermanfaat', 'sentimen' => 'positif'],
    ['teks' => 'Program Pemberdayaan Desa Tingkatkan Produktivitas dan Kesejahteraan Warga', 'sentimen' => 'positif'],
    ['teks' => 'Bantuan Pendidikan Berhasil Meringankan Beban Keluarga Kurang Mampu', 'sentimen' => 'positif'],
    ['teks' => 'Solidaritas Masyarakat Membantu Korban Bencana Memulihkan Kehidupan', 'sentimen' => 'positif'],

    ['teks' => 'Inovasi Teknologi Digital Permudah Pelayanan Administrasi Masyarakat', 'sentimen' => 'positif'],
    ['teks' => 'Pengembangan Aplikasi Lokal Berhasil Mendapatkan Pengakuan Nasional', 'sentimen' => 'positif'],
    ['teks' => 'Pemanfaatan Kecerdasan Buatan Tingkatkan Efisiensi Pelayanan Publik', 'sentimen' => 'positif'],
    ['teks' => 'Perluasan Jaringan Internet Buka Akses Digital bagi Masyarakat Pedesaan', 'sentimen' => 'positif'],
    ['teks' => 'Mahasiswa Berhasil Mengembangkan Aplikasi Inovatif untuk Dunia Pendidikan', 'sentimen' => 'positif'],
    ['teks' => 'Transformasi Digital Perusahaan Berhasil Meningkatkan Produktivitas Kerja', 'sentimen' => 'positif'],
    ['teks' => 'Program Literasi Digital Tingkatkan Kemampuan Masyarakat Menggunakan Teknologi', 'sentimen' => 'positif'],
    ['teks' => 'Inovasi Keamanan Siber Berhasil Memperkuat Perlindungan Data Pengguna', 'sentimen' => 'positif'],
    ['teks' => 'Platform Pembelajaran Digital Membantu Siswa Mengakses Materi Pendidikan', 'sentimen' => 'positif'],
    ['teks' => 'Startup Teknologi Indonesia Berhasil Mengembangkan Produk Inovatif', 'sentimen' => 'positif'],

    ['teks' => 'Atlet Indonesia Berhasil Meraih Medali Emas dalam Kejuaraan Internasional', 'sentimen' => 'positif'],
    ['teks' => 'Tim Sepak Bola Daerah Raih Kemenangan dalam Kompetisi Tingkat Nasional', 'sentimen' => 'positif'],
    ['teks' => 'Prestasi Atlet Muda Berhasil Mengharumkan Nama Daerah di Tingkat Nasional', 'sentimen' => 'positif'],
    ['teks' => 'Destinasi Wisata Lokal Semakin Diminati oleh Wisatawan Domestik', 'sentimen' => 'positif'],
    ['teks' => 'Festival Budaya Daerah Berhasil Menarik Ribuan Pengunjung', 'sentimen' => 'positif'],
    ['teks' => 'Pengembangan Pariwisata Berhasil Meningkatkan Pendapatan Masyarakat Lokal', 'sentimen' => 'positif'],
    ['teks' => 'Atlet Daerah Raih Penghargaan atas Prestasi dalam Kejuaraan Olahraga', 'sentimen' => 'positif'],
    ['teks' => 'Promosi Wisata Digital Berhasil Meningkatkan Jumlah Kunjungan Wisatawan', 'sentimen' => 'positif'],
    ['teks' => 'Pelestarian Budaya Lokal Mendapat Apresiasi dari Berbagai Kalangan', 'sentimen' => 'positif'],
    ['teks' => 'Penyelenggaraan Festival Daerah Sukses Mendorong Pertumbuhan Ekonomi Kreatif', 'sentimen' => 'positif'],

    // --- CONTOH DATA NETRAL ---
    ['teks' => 'Kakanwil Kemenag menghadiri rapat paripurna bersama gubernur hari ini', 'sentimen' => 'netral'],
    ['teks' => 'Pendaftaran seleksi pegawai baru kementerian agama telah dibuka', 'sentimen' => 'netral'],

    ['teks' => 'Pemerintah Daerah Gelar Rapat Koordinasi Pembangunan Tahun 2026', 'sentimen' => 'netral'],
    ['teks' => 'Kementerian Agama Laksanakan Evaluasi Program Kerja Tahunan', 'sentimen' => 'netral'],
    ['teks' => 'Bupati Hadiri Musyawarah Perencanaan Pembangunan Tingkat Kabupaten', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Pendidikan Gelar Sosialisasi Kebijakan Pendidikan Terbaru', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Provinsi Bahas Rencana Pembangunan Infrastruktur Daerah', 'sentimen' => 'netral'],
    ['teks' => 'Pegawai Negeri Sipil Mengikuti Kegiatan Apel Pagi di Kantor Pemerintahan', 'sentimen' => 'netral'],
    ['teks' => 'Kementerian Agama Gelar Rapat Pembahasan Program Pelayanan Masyarakat', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Kependudukan Catat Jumlah Pengurusan Dokumen Administrasi Warga', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Umumkan Jadwal Pelaksanaan Musrenbang Kecamatan', 'sentimen' => 'netral'],
    ['teks' => 'Sejumlah Instansi Pemerintah Ikuti Kegiatan Forum Komunikasi Daerah', 'sentimen' => 'netral'],

    ['teks' => 'Bank Indonesia Umumkan Perkembangan Kondisi Ekonomi Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Harga Beras di Pasar Tradisional Mengalami Perubahan pada Pekan Ini', 'sentimen' => 'netral'],
    ['teks' => 'Pelaku UMKM Ikuti Pelatihan Pengembangan Produk dan Pemasaran Digital', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Bahas Kebijakan Perdagangan dalam Negeri Tahun 2026', 'sentimen' => 'netral'],
    ['teks' => 'Jumlah Kunjungan Konsumen ke Pusat Perbelanjaan Tercatat Selama Libur Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Perusahaan Manufaktur Umumkan Laporan Produksi Kuartal Ketiga', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Perdagangan Gelar Pendataan Harga Kebutuhan Pokok di Pasar', 'sentimen' => 'netral'],
    ['teks' => 'Kegiatan Pameran Produk UMKM Diikuti Puluhan Pelaku Usaha Lokal', 'sentimen' => 'netral'],
    ['teks' => 'Otoritas Jasa Keuangan Rilis Data Perkembangan Industri Perbankan', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Tetapkan Jadwal Penyaluran Bantuan bagi Pelaku Usaha Mikro', 'sentimen' => 'netral'],

    ['teks' => 'Sekolah Menengah Atas Gelar Ujian Tengah Semester bagi Siswa', 'sentimen' => 'netral'],
    ['teks' => 'Universitas Selenggarakan Seminar Nasional Bidang Teknologi Informasi', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Pendidikan Umumkan Jadwal Penerimaan Peserta Didik Baru', 'sentimen' => 'netral'],
    ['teks' => 'Mahasiswa Ikuti Kegiatan Kuliah Umum di Lingkungan Kampus', 'sentimen' => 'netral'],
    ['teks' => 'Guru Mengikuti Workshop Pengembangan Metode Pembelajaran Berbasis Digital', 'sentimen' => 'netral'],
    ['teks' => 'Sejumlah Sekolah Melaksanakan Kegiatan Peringatan Hari Pendidikan Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Kementerian Pendidikan Bahas Rencana Kurikulum untuk Tahun Ajaran Baru', 'sentimen' => 'netral'],
    ['teks' => 'Universitas Buka Pendaftaran Mahasiswa Baru untuk Tahun Akademik Mendatang', 'sentimen' => 'netral'],
    ['teks' => 'Siswa Mengikuti Kompetisi Sains Tingkat Provinsi', 'sentimen' => 'netral'],
    ['teks' => 'Dosen dan Mahasiswa Laksanakan Penelitian Bersama di Laboratorium Kampus', 'sentimen' => 'netral'],

    ['teks' => 'Dinas Lingkungan Hidup Gelar Kegiatan Penanaman Pohon di Kawasan Perkotaan', 'sentimen' => 'netral'],
    ['teks' => 'BMKG Sampaikan Informasi Prakiraan Cuaca Wilayah Kepulauan Bangka Belitung', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Laksanakan Pendataan Kawasan Hutan Mangrove', 'sentimen' => 'netral'],
    ['teks' => 'Komunitas Lingkungan Selenggarakan Kegiatan Bersih Pantai Bersama Warga', 'sentimen' => 'netral'],
    ['teks' => 'Petugas Melakukan Pemantauan Ketinggian Air di Sejumlah Sungai', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Lingkungan Hidup Catat Volume Sampah Harian di Wilayah Perkotaan', 'sentimen' => 'netral'],
    ['teks' => 'BMKG Umumkan Perkembangan Kondisi Gelombang Laut di Perairan Indonesia', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Sosialisasikan Program Pengelolaan Sampah Berbasis Masyarakat', 'sentimen' => 'netral'],
    ['teks' => 'Tim Gabungan Melakukan Pemantauan Kondisi Hutan di Wilayah Konservasi', 'sentimen' => 'netral'],
    ['teks' => 'Kegiatan Penelitian Keanekaragaman Hayati Dilaksanakan di Kawasan Pesisir', 'sentimen' => 'netral'],

    ['teks' => 'Kepolisian Gelar Konferensi Pers Mengenai Hasil Penanganan Sejumlah Kasus', 'sentimen' => 'netral'],
    ['teks' => 'Polres Setempat Laksanakan Kegiatan Patroli Rutin di Wilayah Perkotaan', 'sentimen' => 'netral'],
    ['teks' => 'Petugas Kepolisian Berikan Sosialisasi Kesadaran Hukum kepada Masyarakat', 'sentimen' => 'netral'],
    ['teks' => 'Polda Umumkan Data Penanganan Perkara Selama Tahun 2026', 'sentimen' => 'netral'],
    ['teks' => 'Kepolisian Gelar Operasi Keselamatan Lalu Lintas di Sejumlah Wilayah', 'sentimen' => 'netral'],
    ['teks' => 'Tim Penyidik Melakukan Pemeriksaan terhadap Sejumlah Saksi', 'sentimen' => 'netral'],
    ['teks' => 'Kegiatan Simulasi Penanganan Keadaan Darurat Digelar di Kantor Kepolisian', 'sentimen' => 'netral'],
    ['teks' => 'Polisi Melaksanakan Pendataan Kendaraan dalam Operasi Lalu Lintas', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah dan Kepolisian Bahas Program Pencegahan Tindak Kriminal', 'sentimen' => 'netral'],
    ['teks' => 'Kepolisian Selenggarakan Kegiatan Edukasi Keamanan Digital bagi Pelajar', 'sentimen' => 'netral'],

    ['teks' => 'Dinas Kesehatan Selenggarakan Pemeriksaan Kesehatan Gratis bagi Masyarakat', 'sentimen' => 'netral'],
    ['teks' => 'Rumah Sakit Umum Daerah Umumkan Jadwal Pelayanan Poliklinik', 'sentimen' => 'netral'],
    ['teks' => 'Puskesmas Laksanakan Kegiatan Posyandu untuk Balita dan Ibu Hamil', 'sentimen' => 'netral'],
    ['teks' => 'Kementerian Kesehatan Rilis Data Perkembangan Pelayanan Kesehatan Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Tenaga Medis Mengikuti Pelatihan Penanganan Kegawatdaruratan', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Gelar Kampanye Gerakan Masyarakat Hidup Sehat', 'sentimen' => 'netral'],
    ['teks' => 'Rumah Sakit Gelar Seminar Kesehatan dalam Rangka Hari Kesehatan Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Kesehatan Lakukan Pendataan Fasilitas Kesehatan di Wilayah Kabupaten', 'sentimen' => 'netral'],
    ['teks' => 'Program Imunisasi Anak Dilaksanakan di Sejumlah Puskesmas', 'sentimen' => 'netral'],
    ['teks' => 'Dokter dan Tenaga Kesehatan Mengikuti Pertemuan Ilmiah Tahunan', 'sentimen' => 'netral'],

    ['teks' => 'Dinas Pekerjaan Umum Umumkan Rencana Pembangunan Jalan Kabupaten', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Lakukan Pendataan Kondisi Infrastruktur Jembatan', 'sentimen' => 'netral'],
    ['teks' => 'Pembangunan Terminal Baru Memasuki Tahap Penyelesaian Konstruksi', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Perhubungan Gelar Sosialisasi Penggunaan Transportasi Umum', 'sentimen' => 'netral'],
    ['teks' => 'Petugas Melakukan Pemeriksaan Berkala terhadap Fasilitas Jalan Raya', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Umumkan Rencana Pengembangan Jalur Transportasi Antarkota', 'sentimen' => 'netral'],
    ['teks' => 'Proyek Pembangunan Gedung Pelayanan Publik Memasuki Tahap Pengecoran', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Perhubungan Catat Jumlah Kendaraan yang Melintas di Jalan Utama', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Bahas Rencana Penataan Kawasan Parkir Perkotaan', 'sentimen' => 'netral'],
    ['teks' => 'Kegiatan Pemeliharaan Infrastruktur Jalan Dilaksanakan di Sejumlah Kecamatan', 'sentimen' => 'netral'],

    ['teks' => 'Pemerintah Daerah Salurkan Bantuan Sosial kepada Sejumlah Keluarga Penerima Manfaat', 'sentimen' => 'netral'],
    ['teks' => 'Karang Taruna Gelar Kegiatan Bakti Sosial Bersama Masyarakat', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Sosial Lakukan Pendataan terhadap Kelompok Penerima Bantuan', 'sentimen' => 'netral'],
    ['teks' => 'Masyarakat Mengikuti Kegiatan Gotong Royong di Lingkungan Permukiman', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Selenggarakan Program Pelatihan Keterampilan bagi Pencari Kerja', 'sentimen' => 'netral'],
    ['teks' => 'Komunitas Pemuda Gelar Pertemuan untuk Membahas Kegiatan Kemasyarakatan', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Sosial Sosialisasikan Program Perlindungan bagi Kelompok Rentan', 'sentimen' => 'netral'],
    ['teks' => 'Badan Pusat Statistik Umumkan Data Jumlah Penduduk Tahun 2026', 'sentimen' => 'netral'],
    ['teks' => 'Warga Mengikuti Kegiatan Musyawarah Perencanaan Pembangunan Desa', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Desa Gelar Pendataan Kebutuhan Masyarakat di Tingkat Dusun', 'sentimen' => 'netral'],

    ['teks' => 'Kementerian Komunikasi Gelar Sosialisasi Pemanfaatan Teknologi Digital', 'sentimen' => 'netral'],
    ['teks' => 'Perusahaan Teknologi Luncurkan Pembaruan Aplikasi Layanan Digital', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Terapkan Sistem Administrasi Berbasis Elektronik', 'sentimen' => 'netral'],
    ['teks' => 'Mahasiswa Kembangkan Aplikasi Berbasis Kecerdasan Buatan untuk Pendidikan', 'sentimen' => 'netral'],
    ['teks' => 'Pengguna Internet di Indonesia Mengalami Perubahan Pola Aktivitas Digital', 'sentimen' => 'netral'],
    ['teks' => 'Komunitas Teknologi Selenggarakan Seminar Mengenai Keamanan Siber', 'sentimen' => 'netral'],
    ['teks' => 'Perusahaan Telekomunikasi Umumkan Perluasan Jaringan Internet di Daerah', 'sentimen' => 'netral'],
    ['teks' => 'Kementerian Komunikasi Publikasikan Data Penggunaan Internet Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Sekolah Mulai Menggunakan Platform Digital dalam Kegiatan Pembelajaran', 'sentimen' => 'netral'],
    ['teks' => 'Pengembang Perangkat Lunak Perkenalkan Fitur Baru pada Aplikasi Digital', 'sentimen' => 'netral'],

    ['teks' => 'Tim Sepak Bola Daerah Mengikuti Turnamen Antarprovinsi Tahun 2026', 'sentimen' => 'netral'],
    ['teks' => 'Komite Olahraga Nasional Gelar Rapat Persiapan Kejuaraan Daerah', 'sentimen' => 'netral'],
    ['teks' => 'Dinas Pariwisata Catat Jumlah Kunjungan Wisatawan Selama Libur Akhir Tahun', 'sentimen' => 'netral'],
    ['teks' => 'Festival Budaya Daerah Digelar dengan Menghadirkan Berbagai Pertunjukan Seni', 'sentimen' => 'netral'],
    ['teks' => 'Atlet Muda Mengikuti Seleksi Cabang Olahraga Tingkat Provinsi', 'sentimen' => 'netral'],
    ['teks' => 'Pemerintah Daerah Gelar Promosi Destinasi Wisata dalam Pameran Pariwisata Nasional', 'sentimen' => 'netral'],
    ['teks' => 'Museum Daerah Selenggarakan Pameran Koleksi Sejarah dan Kebudayaan Lokal', 'sentimen' => 'netral'],
    ['teks' => 'Penyelenggara Umumkan Jadwal Pelaksanaan Kejuaraan Olahraga Tingkat Nasional', 'sentimen' => 'netral']
    
    // Silakan tambahkan ratusan kalimat lain di sini sesuka Anda!
];

$total_kata_masuk = 0;

// 2. LOOPING: Proses setiap kalimat di dalam dataset
foreach ($dataset as $data) {
    $teks_mentah = $data['teks'];
    $sentimen = strtolower($data['sentimen']);
    
    // Bersihkan teks menggunakan mesin preprocessing
    $teks_bersih = bersihkanTeks($teks_mentah);
    $array_kata = explode(" ", $teks_bersih);
    $frekuensi_kata = array_count_values($array_kata);
    
    // Masukkan ke database bayes_kata
    if (in_array($sentimen, ['positif', 'negatif', 'netral'])) {
        foreach ($frekuensi_kata as $kata => $jumlah_muncul) {
            if (trim($kata) == "") continue;
            
            $kata_aman = mysqli_real_escape_string($koneksi, $kata);
            
            $query_bayes = "INSERT INTO bayes_kata (kata, $sentimen) 
                            VALUES ('$kata_aman', $jumlah_muncul) 
                            ON DUPLICATE KEY UPDATE $sentimen = $sentimen + $jumlah_muncul";
            
            if (mysqli_query($koneksi, $query_bayes)) {
                $total_kata_masuk++;
            }
        }
    }
    
    echo "Teks: <i>'$teks_mentah'</i> <b>(Berhasil diproses ke kelas $sentimen)</b><br>";
}

echo "<br><h3 style='color:green;'>Selesai! Berhasil menginjeksi/memperbarui $total_kata_masuk kata ke dalam memori AI.</h3>";
?>
<?php
// Lokasi: D:\software\laragon\www\api_ekliping\prediksi_bayes.php

function tebakSentimen($teks_mentah, $koneksi) {
    $teks_bersih = bersihkanTeks($teks_mentah);
    $array_kata = explode(" ", $teks_bersih);

    $query_total = mysqli_query($koneksi, "SELECT 
        SUM(positif) as total_pos, 
        SUM(netral) as total_net, 
        SUM(negatif) as total_neg,
        COUNT(id) as vocab_size
        FROM bayes_kata");
        
    $data_total = mysqli_fetch_assoc($query_total);

    $total_pos = $data_total['total_pos'] ?? 0;
    $total_net = $data_total['total_net'] ?? 0;
    $total_neg = $data_total['total_neg'] ?? 0;
    $vocab_size = $data_total['vocab_size'] ?? 0; 

    if ($vocab_size == 0) return "Netral";

    $total_semua = $total_pos + $total_net + $total_neg;

    // PERBAIKAN: Menambahkan Prior Probability (Peluang Awal)
    // Jika data Positif sangat banyak, Prior Positif akan memberikan poin plus dari awal
    $prior_pos = ($total_pos + 1) / ($total_semua + 3);
    $prior_net = ($total_net + 1) / ($total_semua + 3);
    $prior_neg = ($total_neg + 1) / ($total_semua + 3);

    // Skor awal tidak lagi 0, melainkan diambil dari Prior
    $score_pos = log($prior_pos);
    $score_net = log($prior_net);
    $score_neg = log($prior_neg);

    foreach ($array_kata as $kata) {
        if (trim($kata) == "") continue;

        $kata_aman = mysqli_real_escape_string($koneksi, $kata);
        $query_kata = mysqli_query($koneksi, "SELECT positif, netral, negatif FROM bayes_kata WHERE kata = '$kata_aman'");
        
        $jml_pos = 0; $jml_net = 0; $jml_neg = 0;
        if (mysqli_num_rows($query_kata) > 0) {
            $data_kata = mysqli_fetch_assoc($query_kata);
            $jml_pos = $data_kata['positif'];
            $jml_net = $data_kata['netral'];
            $jml_neg = $data_kata['negatif'];
        }

        // Laplace Smoothing
        $prob_pos = ($jml_pos + 1) / ($total_pos + $vocab_size);
        $prob_net = ($jml_net + 1) / ($total_net + $vocab_size);
        $prob_neg = ($jml_neg + 1) / ($total_neg + $vocab_size);

        $score_pos += log($prob_pos);
        $score_net += log($prob_net);
        $score_neg += log($prob_neg);
    }

    if ($score_pos > $score_net && $score_pos > $score_neg) {
        return "Positif";
    } elseif ($score_neg > $score_pos && $score_neg > $score_net) {
        return "Negatif";
    } else {
        return "Netral";
    }
}
?>
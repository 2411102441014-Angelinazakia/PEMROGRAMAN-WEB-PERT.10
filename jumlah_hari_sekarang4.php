<?php
// Ambil angka bulan saat ini (1-12)
$bulan_angka = (int)date("n");
$bulan_nama = date("F"); // Ambil nama bulan (opsional, untuk tampilan)
$jumlah_hari = "";

// Menggunakan SWITCH untuk menentukan jumlah hari
switch ($bulan_angka) {
    case 1: // Januari
    case 3: // Maret
    case 5: // Mei
    case 7: // Juli
    case 8: // Agustus
    case 10: // Oktober
    case 12: // Desember
        $jumlah_hari = "31 hari";
        break;
    case 4: // April
    case 6: // Juni
    case 9: // September
    case 11: // November
        $jumlah_hari = "30 hari";
        break;
    case 2: // Februari
        // Di PHP, Anda bisa menggunakan fungsi date('t') untuk hasil akurat
        // Namun, sesuai soal yang fokus pada SWITCH, kita gunakan output non-presisi
        $jumlah_hari = "28 atau 29 hari (tergantung Tahun Kabisat)";
        break;
    default:
        $jumlah_hari = "Bulan tidak valid"; // Seharusnya tidak terjadi karena menggunakan date("n")
        break;
}

echo "<h3>Pengecekan Jumlah Hari Bulan Saat Ini</h3>";
echo "Bulan saat ini adalah Bulan ke-$bulan_angka (**$bulan_nama**).<br>";
echo "Jumlah hari dalam bulan **$bulan_nama** adalah: **$jumlah_hari**";
?>
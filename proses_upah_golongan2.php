<?php
$golongan = strtoupper($_POST['golongan']);
$jam_kerja = (int)$_POST['jam_kerja'];
$upah_lembur_per_jam = 3000;
$batas_jam_normal = 48;
$upah_per_jam = 0;
$total_upah = 0;
$jam_lembur = 0;

// 1. Tentukan Upah Per Jam Berdasarkan Golongan (Menggunakan SWITCH)
switch ($golongan) {
    case 'A':
        $upah_per_jam = 4000;
        break;
    case 'B':
        $upah_per_jam = 5000;
        break;
    case 'C':
        $upah_per_jam = 6000;
        break;
    case 'D':
        $upah_per_jam = 7500;
        break;
    default:
        echo "Golongan tidak valid!";
        exit;
}

// 2. Hitung Upah Normal dan Lembur (Menggunakan IF-ELSE)
if ($jam_kerja > $batas_jam_normal) {
    $jam_normal = $batas_jam_normal;
    $jam_lembur = $jam_kerja - $batas_jam_normal;
    
    $upah_normal = $jam_normal * $upah_per_jam;
    $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
    $total_upah = $upah_normal + $upah_lembur;
} else {
    $jam_normal = $jam_kerja;
    $total_upah = $jam_normal * $upah_per_jam;
    $upah_normal = $total_upah;
    $upah_lembur = 0;
}

echo "<h3>Hasil Perhitungan Upah Karyawan</h3>";
echo "<table>";
echo "<tr><td>Golongan Karyawan</td><td>: **$golongan**</td></tr>";
echo "<tr><td>Upah per Jam (Normal)</td><td>: Rp " . number_format($upah_per_jam, 0, ',', '.') . "</td></tr>";
echo "<tr><td>Total Jam Kerja</td><td>: $jam_kerja jam</td></tr>";
if ($jam_lembur > 0) {
    echo "<tr><td>Jam Lembur</td><td>: **$jam_lembur jam**</td></tr>";
    echo "<tr><td>Upah Lembur</td><td>: Rp " . number_format($upah_lembur, 0, ',', '.') . "</td></tr>";
}
echo "<tr><td>Upah Normal</td><td>: Rp " . number_format($upah_normal, 0, ',', '.') . "</td></tr>";
echo "<tr><td><h4>Total Upah Mingguan</h4></td><td>: <h4>**Rp " . number_format($total_upah, 0, ',', '.') . "**</h4></td></tr>";
echo "</table>";
?>
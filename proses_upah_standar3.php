<?php
$jam_kerja = (int)$_POST['jam_kerja'];
$upah_normal_per_jam = 2000;
$upah_lembur_per_jam = 3000;
$batas_jam_normal = 48;
$total_upah = 0;
$jam_lembur = 0;
$upah_normal = 0;
$upah_lembur = 0;

if ($jam_kerja > $batas_jam_normal) {
    // Ada lembur
    $jam_normal = $batas_jam_normal;
    $jam_lembur = $jam_kerja - $batas_jam_normal;
    
    $upah_normal = $jam_normal * $upah_normal_per_jam;
    $upah_lembur = $jam_lembur * $upah_lembur_per_jam;
    $total_upah = $upah_normal + $upah_lembur;
} else {
    // Tidak ada lembur
    $jam_normal = $jam_kerja;
    $upah_normal = $jam_normal * $upah_normal_per_jam;
    $total_upah = $upah_normal;
}

echo "<h3>Hasil Perhitungan Upah Karyawan Honorer</h3>";
echo "Jumlah Jam Kerja: **$jam_kerja jam**<br>";
if ($jam_lembur > 0) {
    echo "Jam Lembur: **$jam_lembur jam**<br>";
    echo "Upah Lembur: Rp " . number_format($upah_lembur, 0, ',', '.') . "<br>";
}
echo "Upah Normal: Rp " . number_format($upah_normal, 0, ',', '.') . "<br>";
echo "<h4>Total Upah Diterima: **Rp " . number_format($total_upah, 0, ',', '.') . "**</h4>";
?>
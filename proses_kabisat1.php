<?php
$tahun = (int)$_POST['tahun'];
$hasil = "";

// Syarat Kabisat: (Habis dibagi 4 DAN tidak habis dibagi 100) ATAU (habis dibagi 400)
$is_kabisat = (($tahun % 4 == 0) && ($tahun % 100 != 0)) || ($tahun % 400 == 0);

if ($is_kabisat) {
    $hasil = "termasuk **Tahun Kabisat**.";
} else {
    $hasil = "bukan Tahun Kabisat.";
}

echo "<h3>Hasil Pengecekan Tahun</h3>";
echo "Tahun yang dicek: **$tahun**<br>";
echo "Kesimpulan: Tahun **$tahun** $hasil";
?>
<?php
require_once __DIR__ . '/helpers/functions.php';

echo "<h2>Hasil Perhitungan</h2>";

echo "Nilai: 85<br>";
echo "Predikat: " . tentukanStatusNilai(85);

echo "<hr>";

echo "Total Belanja: Rp ";
echo number_format(hitungTotal(15000, 3), 0, ',', '.');
?>
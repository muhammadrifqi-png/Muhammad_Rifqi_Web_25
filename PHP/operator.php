<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;
$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;
$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;
$a += $b;
$a -= $b;
$a *= $b;
$a /= $b;
$a %= $b;
$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;
echo "Hasil penjumlahan: $hasilTambah <br>";
echo "Hasil pengurangan: $hasilKurang <br>";
echo "Hasil perkalian: $hasilKali <br>";
echo "Hasil pembagian: $hasilBagi <br>";
echo "Sisa pembagian: $sisaBagi <br>";
echo "Hasil pangkat: $pangkat <br>";
echo "Hasil sama: "; var_dump($hasilSama);
echo "Hasil tidak sama: "; var_dump($hasilTidakSama);
echo "Hasil lebih kecil: "; var_dump($hasilLebihKecil);
echo "Hasil lebih besar: "; var_dump($hasilLebihBesar);
echo "Hasil lebih kecil sama: "; var_dump($hasilLebihKecilSama);
echo "Hasil lebih besar sama: "; var_dump($hasilLebihBesarSama);
echo "Hasil AND: "; var_dump($hasilAnd);
echo "Hasil OR: "; var_dump($hasilOr);
echo "Hasil NOT A: "; var_dump($hasilNotA);
echo "Hasil NOT B: "; var_dump($hasilNotB);
$a += $b;
echo "Hasil += : $a <br>";

$a -= $b;
echo "Hasil -= : $a <br>";

$a *= $b;
echo "Hasil *= : $a <br>";

$a /= $b;
echo "Hasil /= : $a <br>";

$a %= $b;
echo "Hasil %= : $a <br>";
echo "Hasil identik: ";
var_dump($hasilIdentik);

echo "Hasil tidak identik: ";
var_dump($hasilTidakIdentik);
$totalKursi = 45;
$kursiTerisi = 28;
$kursiKosong = $totalKursi - $kursiTerisi;

$persenKosong = ($kursiKosong / $totalKursi) * 100;

echo "Total kursi: $totalKursi <br>";
echo "Kursi terisi: $kursiTerisi <br>";
echo "Kursi kosong: $kursiKosong <br>";
echo "Persentase kursi kosong: " . number_format($persenKosong, 2) . "%";
?>
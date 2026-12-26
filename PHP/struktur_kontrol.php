<?php
$nilaiNumerik = 92;

if ($nilaiNumerik >= 90 && $nilaiNumerik <= 100) {
    echo "Nilai huruf: A";
} elseif ($nilaiNumerik >= 80 && $nilaiNumerik < 90) {
    echo "Nilai huruf: B";
} elseif ($nilaiNumerik >= 70 && $nilaiNumerik < 80) {
    echo "Nilai huruf: C";
} elseif ($nilaiNumerik < 70) {
    echo "Nilai huruf: D";
}
$jarakSaatIni = 0;
$jarakTarget = 500;
$peningkatanHarian = 30;
$hari = 0;

while ($jarakSaatIni < $jarakTarget) {
    $jarakSaatIni += $peningkatanHarian;
    $hari++;
}

echo "Atlet tersebut memerlukan $hari hari untuk mencapai jarak 500 kilometer.";
$jumlahLahan = 10;
$tanamanPerLahan = 5;
$buahPerTanaman = 10;
$jumlahBuah = 0;

for ($i = 1; $i <= $jumlahLahan; $i++) {
    $jumlahBuah += ($tanamanPerLahan * $buahPerTanaman);
}

echo "Jumlah buah yang akan dipanen adalah: $jumlahBuah";
$skorUjian = [85, 92, 78, 96, 88];
$totalSkor = 0;

foreach ($skorUjian as $skor) {
    $totalSkor += $skor;
}

echo "Total skor ujian adalah: $totalSkor";
$nilaiSiswa = [85, 92, 58, 64, 90, 55, 88, 79, 70, 96];

foreach ($nilaiSiswa as $nilai) {
    if ($nilai < 60) {
        echo "Nilai: $nilai (Tidak lulus) <br>";
        continue;
    }

    echo "Nilai: $nilai (Lulus) <br>";
}
$nilaiSiswa = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

sort($nilaiSiswa);

$nilaiTengah = array_slice($nilaiSiswa, 2, 6);
$totalNilai = 0;

foreach ($nilaiTengah as $nilai) {
    $totalNilai += $nilai;
}

echo "Total nilai setelah mengabaikan dua nilai tertinggi dan terendah adalah: $totalNilai";
$hargaProduk = 120000;
$diskon = 0;

if ($hargaProduk > 100000) {
    $diskon = 20;
}

$potonganHarga = $hargaProduk * ($diskon / 100);
$hargaBayar = $hargaProduk - $potonganHarga;

echo "Harga produk: Rp" . $hargaProduk . "<br>";
echo "Diskon: " . $diskon . "%<br>";
echo "Potongan harga: Rp" . $potonganHarga . "<br>";
echo "Total yang harus dibayar: Rp" . $hargaBayar;
$totalSkor = 600;

$hadiahTambahan = ($totalSkor > 500) ? "YA" : "TIDAK";

echo "Total skor pemain adalah: $totalSkor poin<br>";
echo "Apakah pemain mendapatkan hadiah tambahan? $hadiahTambahan";
?>
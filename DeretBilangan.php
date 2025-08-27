<?php
echo "<br>Nama: Nuril Aisyahroni";
echo "<br>NIM: E41240833<br>";
echo "<br>";
echo "Deret 1: Kelipatan 2 (10 angka)<br>";
$angka = 2;
for ($i = 1; $i <= 10; $i++) {
    echo $angka . " ";
    $angka += 2; 
}

echo "<br><br>";

echo "Deret 2: Pola kelipatan 2 dengan pengurangan 1 (10 angka)<br>";
$angka = 12;
for ($i = 1; $i <= 10; $i++) {
    echo $angka . " ";
    if ($i % 2 == 1) {
        $angka *= 2;
    } else {
        $angka -= 1;
    }
}
?>
<?php
// 1. Membuat function dengan logika if-else
function cekKelulusan($nilai) {
    if ($nilai >= 75) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}

// 2. Memanggil function dengan nilai yang berbeda
$nilaiAndi = 85;
$nilaiBudi = 70;

echo "Nilai Andi: $nilaiAndi - Hasil: " . cekKelulusan($nilaiAndi) . "<br>";
echo "Nilai Budi: $nilaiBudi - Hasil: " . cekKelulusan($nilaiBudi);
?>
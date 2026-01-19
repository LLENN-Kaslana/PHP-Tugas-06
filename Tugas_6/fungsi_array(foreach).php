<?php
// 1. Membuat function yang menerima parameter array
function hitungTotalNilai($daftarNilai) {
    $total = 0; // Variabel penampung untuk menyimpan hasil penjumlahan

    // 2. Menggunakan foreach untuk menjumlahkan setiap nilai
    foreach ($daftarNilai as $n) {
        $total += $n; // Sama dengan: $total = $total + $n
    }

    return $total; // Mengembalikan hasil akhir
}

// 3. Menyiapkan array data angka
$dataNilai = [80, 90, 75, 85];

// 4. Memanggil function dan menampilkan hasil
$hasilTotal = hitungTotalNilai($dataNilai);

echo "Daftar Nilai: " . implode(", ", $dataNilai) . "<br>";
echo "Total Nilai: " . $hasilTotal;
?>
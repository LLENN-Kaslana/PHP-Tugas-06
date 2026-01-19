<?php
// 1. Membuat function yang mengembalikan (return) nilai
function hitungLuasPersegi($sisi) {
    $luas = $sisi * $sisi;
    return $luas; // Mengirimkan hasil perhitungan keluar dari fungsi
}

// 2. Memanggil function dan menyimpan hasilnya ke dalam variabel
$sisiInput = 5;
$hasil = hitungLuasPersegi($sisiInput);

// 3. Menampilkan hasil
echo "Luas persegi dengan sisi $sisiInput adalah: " . $hasil;
?>
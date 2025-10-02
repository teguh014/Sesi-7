<?php
// Deklarasi variabel
$nama = "Laptop ASUS";
$harga = 8000000;

// Operator
$diskon = 500000;
$harga_setelah_diskon = $harga - $diskon;

// if-else
if ($harga_setelah_diskon > 7000000) {
    echo "Harga produk masih di atas 7 juta.";
} else {
    echo "Harga produk sudah di bawah 7 juta.";
}
?>

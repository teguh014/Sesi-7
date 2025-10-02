<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "ecommerce");

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];

// Validasi sederhana (tidak boleh kosong)
if (empty($nama) || empty($harga) || empty($deskripsi)) {
    echo "Semua field harus diisi!";
} else {
    // Simpan ke database
    $sql = "INSERT INTO products (nama_produk, harga, deskripsi, stok) 
            VALUES ('$nama', '$harga', '$deskripsi', 10)";

    if ($conn->query($sql) === TRUE) {
        echo "Produk berhasil ditambahkan!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

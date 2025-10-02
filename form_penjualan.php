<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['role'] !== 'Petugas') {
    header("location: index.html"); 
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Penjualan Baru</title>
</head>
<body>
    <h2>Form Input Penjualan Baru</h2>
    <p>Ini adalah tempat untuk memulai transaksi baru. Untuk membuatnya berfungsi, Anda perlu menambahkan input ID Pelanggan, tabel untuk detail produk yang dibeli, dan logika PHP untuk menyimpan data ke tabel `penjualan` dan `detail_penjualan`.</p>
    <p>Karena ini hanya *placeholder* form, tidak ada proses yang terjadi saat ini.</p>
    
    <br>
    <a href="beranda_petugas.php">← Kembali ke Beranda</a>
</body>
</html>
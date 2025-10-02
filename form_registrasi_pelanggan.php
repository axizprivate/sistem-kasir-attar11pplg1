<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['role'] !== 'Petugas') {
    header("location: index.html"); 
    exit();
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Pelanggan Baru</title>
</head>
<body>
    <h2>Form Registrasi Pelanggan</h2>
    <form action="proses_registrasi_pelanggan.php" method="POST">
        <label for="id_pelanggan">ID Pelanggan (4 Digit):</label><br>
        <input type="number" id="id_pelanggan" name="id_pelanggan" required><br><br>

        <label for="nama_pelanggan">Nama Pelanggan:</label><br>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" required><br><br>

        <label for="alamat">Alamat:</label><br>
        <textarea id="alamat" name="alamat"></textarea><br><br>

        <label for="no_telp">No. Telp (Maks 5 Digit):</label><br>
        <input type="text" id="no_telp" name="no_telp" maxlength="5"><br><br>

        <button type="submit">Simpan Pelanggan</button>
    </form>
    <br>
    <a href="beranda_petugas.php">← Kembali ke Beranda</a>
</body>
</html>
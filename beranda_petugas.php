<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true) {
    header("location: index.html"); 
    exit();
}
$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Kasir - <?php echo $role; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { background-color: #f2f2f2; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .menu a { margin-right: 15px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Selamat Datang, <?php echo $username; ?>! (<?php echo $role; ?>)</h1>
        <p>Ini adalah beranda sistem kasir Anda.</p>
    </div>
    
    <div class="menu">
        <h2>Menu <?php echo $role; ?></h2>
        <a href="laporan_pembelian.php">Cek Laporan Pembelian</a>
        <a href="form_registrasi_pelanggan.php">Registrasi Pelanggan Baru</a>
        <a href="form_penjualan.php">Input Penjualan Baru</a>
        <a href="logout.php" style="color: red;">Logout</a>
    </div>
</body>
</html>
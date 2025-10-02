<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true || $_SESSION['role'] !== 'Administrator') {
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
    <title>Beranda Admin - <?php echo $role; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #ffe0e0; }
        .header { background-color: #f2cccc; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid red; }
        .menu a { margin-right: 15px; text-decoration: none; color: #a00000; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Selamat Datang di Dashboard Admin, <?php echo $username; ?>! (<?php echo $role; ?>)</h1>
        <p>Anda memiliki hak akses untuk **Mengecek Pembelian** (Laporan).</p>
    </div>
    
    <div class="menu">
        <h2>Menu Administrator</h2>
        <a href="laporan_pembelian.php">✅ Cek Laporan Pembelian Lengkap</a>
        <a href="laporan_stok.php">📝 Cek Laporan Stok Produk</a>
        <br><br>
        <a href="logout.php" style="color: red;">❌ Logout</a>
    </div>
</body>
</html>
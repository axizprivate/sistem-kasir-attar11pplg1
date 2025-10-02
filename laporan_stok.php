<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true) {
    header("location: index.html");
    exit();
}
include 'koneksi.php';

$query = "SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Produk</title>
</head>
<body>
    <a href="<?php echo ($_SESSION['role'] == 'Administrator' ? 'beranda_admin.php' : 'beranda_petugas.php'); ?>">← Kembali ke Beranda</a>
    <h2>Laporan Stok Produk (Akses: <?php echo $_SESSION['role']; ?>)</h2>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok Tersedia</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id_produk']; ?></td>
                    <td><?php echo $row['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($row['harga'], 2, ',', '.'); ?></td>
                    <td><?php echo $row['stok']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada data produk di dalam stok.</p>
    <?php endif; ?>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['login_status']) || $_SESSION['login_status'] !== true) {
    header("location: index.html");
    exit();
}
include 'koneksi.php';

$query = "
    SELECT 
        p.id_penjualan,
        p.tgl_penjualan,
        c.nama_pelanggan,
        SUM(dp.subtotal) AS total_transaksi
    FROM 
        penjualan p
    JOIN 
        pelanggan c ON p.id_pelanggan = c.id_pelanggan
    JOIN 
        detail_penjualan dp ON p.id_penjualan = dp.id_penjualan
    GROUP BY 
        p.id_penjualan, p.tgl_penjualan, c.nama_pelanggan
    ORDER BY 
        p.tgl_penjualan DESC;
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Gagal: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian - <?php echo $_SESSION['role']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .back-button { margin-bottom: 20px; display: inline-block; padding: 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <a href="<?php echo ($_SESSION['role'] == 'Administrator' ? 'beranda_admin.php' : 'beranda_petugas.php'); ?>" class="back-button">← Kembali ke Beranda</a>
    <h2>Laporan Daftar Transaksi Penjualan (Akses: <?php echo $_SESSION['role']; ?>)</h2>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID Penjualan</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id_penjualan']; ?></td>
                    <td><?php echo date('d-m-Y', strtotime($row['tgl_penjualan'])); ?></td>
                    <td><?php echo $row['nama_pelanggan']; ?></td>
                    <td>Rp <?php echo number_format($row['total_transaksi'], 2, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Tidak ada data penjualan yang ditemukan.</p>
    <?php endif; ?>
</body>
</html>
<<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include 'config.php';

$jumlah_barang = mysqli_fetch_array(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_barang"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Inventaris</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Selamat datang, <?php echo $_SESSION['username']; ?></h3>
    <hr>
    <div class="alert alert-info">
        Total Barang Tercatat: <strong><?php echo $jumlah_barang; ?></strong>
    </div>
    <a href="barang.php" class="btn btn-primary">Kelola Barang</a>
    <a href="laporan.php" class="btn btn-success">Laporan</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>
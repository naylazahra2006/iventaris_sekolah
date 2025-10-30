<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Laporan Data Barang</h3>
    <table class="table table-bordered">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Lokasi</th>
        </tr>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM tb_barang");
        while ($d = mysqli_fetch_assoc($data)) {
            echo "<tr>
                    <td>{$d['kode_barang']}</td>
                    <td>{$d['nama_barang']}</td>
                    <td>{$d['kategori']}</td>
                    <td>{$d['jumlah']}</td>
                    <td>{$d['kondisi']}</td>
                    <td>{$d['lokasi']}</td>
                </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
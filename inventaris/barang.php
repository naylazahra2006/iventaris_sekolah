<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang - Inventaris</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Data Barang</h3>
    <a href="tambah_barang.php" class="btn btn-success mb-3">+ Tambah Barang</a>
    <table class="table table-bordered table-striped">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM tb_barang");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $d['kode_barang'] ?></td>
            <td><?= $d['nama_barang'] ?></td>
            <td><?= $d['kategori'] ?></td>
            <td><?= $d['jumlah'] ?></td>
            <td><?= $d['kondisi'] ?></td>
            <td><?= $d['lokasi'] ?></td>
            <td>
                <a href="edit_barang.php?id=<?= $d['id_barang'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus_barang.php?id=<?= $d['id_barang'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($koneksi, "INSERT INTO tb_barang VALUES (NULL, '$kode', '$nama', '$kategori', '$jumlah', '$kondisi', '$lokasi', '')");
    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Tambah Barang</h3>
    <form method="POST">
        <input type="text" name="kode_barang" placeholder="Kode Barang" class="form-control mb-2" required>
        <input type="text" name="nama_barang" placeholder="Nama Barang" class="form-control mb-2" required>
        <input type="text" name="kategori" placeholder="Kategori" class="form-control mb-2" required>
        <input type="number" name="jumlah" placeholder="Jumlah" class="form-control mb-2" required>
        <select name="kondisi" class="form-control mb-2">
            <option>Baik</option>
            <option>Rusak</option>
            <option>Hilang</option>
        </select>
        <input type="text" name="lokasi" placeholder="Lokasi" class="form-control mb-2" required>
        <button name="simpan" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>
<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tb_barang WHERE id_barang=$id"));

if (isset($_POST['update'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($koneksi, "UPDATE tb_barang SET kode_barang='$kode', nama_barang='$nama', kategori='$kategori', jumlah='$jumlah', kondisi='$kondisi', lokasi='$lokasi' WHERE id_barang=$id");
    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Edit Barang</h3>
    <form method="POST">
        <input type="text" name="kode_barang" class="form-control mb-2" value="<?= $data['kode_barang'] ?>" required>
        <input type="text" name="nama_barang" class="form-control mb-2" value="<?= $data['nama_barang'] ?>" required>
        <input type="text" name="kategori" class="form-control mb-2" value="<?= $data['kategori'] ?>" required>
        <input type="number" name="jumlah" class="form-control mb-2" value="<?= $data['jumlah'] ?>" required>
        <select name="kondisi" class="form-control mb-2">
            <option <?= $data['kondisi']=='Baik'?'selected':'' ?>>Baik</option>
            <option <?= $data['kondisi']=='Rusak'?'selected':'' ?>>Rusak</option>
            <option <?= $data['kondisi']=='Hilang'?'selected':'' ?>>Hilang</option>
        </select>
        <input type="text" name="lokasi" class="form-control mb-2" value="<?= $data['lokasi'] ?>" required>
        <button name="update" class="btn btn-primary">Update</button>
    </form>
</div>
</body>
</html>
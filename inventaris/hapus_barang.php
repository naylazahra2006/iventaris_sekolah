<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tb_barang WHERE id_barang=$id");
header("Location: barang.php");
?>
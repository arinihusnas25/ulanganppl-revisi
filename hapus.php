<?php
session_start();
if  ($_SESSION['role'] != 'Owner') {
    echo "AKses ditolak! Halaman ini hanya untuk Admin";
    exit;
}
require "functions.php";

if (!isset($_GET['id'])) {
    die("ID penjualan tidak ditemukan!");
}

$id = intval($_GET['id']);

$query = "DELETE FROM penjualan WHERE id_jual = $id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Data berhasil dihapus!'); 
          window.location.href='index.php';</script>";
} else {
    echo "Gagal hapus data: " . mysqli_error($conn);
}
?>
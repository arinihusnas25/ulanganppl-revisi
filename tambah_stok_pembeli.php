<?php
session_start();
require "function.php";

if (!isset($_SESSION['role'])) {
    echo "Silakan login dulu!";
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pembeli = query("SELECT * FROM pembeli WHERE id_pembeli = $id");

if (!$pembeli) {
    echo "Pembeli tidak ditemukan!";
    exit;
}

// Kalau form dikirim
if (isset($_POST['tambah'])) {
    $jumlah = intval($_POST['jumlah']);
    if ($jumlah > 0) {
        $update = mysqli_query($conn, "UPDATE pembeli SET stok = stok + $jumlah WHERE id_pembeli = $id");
        if ($update) {
            echo "<script>alert('Stok berhasil ditambahkan!');window.location='pembeli.php';</script>";
        } else {
            echo "Gagal update stok: " . mysqli_error($conn);
        }
    } else {
        echo "Jumlah harus lebih dari 0!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Stok Pembeli</title>
</head>
<body>
    <h2>Tambah Stok untuk <?= $pembeli[0]['nama_pembeli']; ?></h2>
    <p>Stok saat ini: <b><?= $pembeli[0]['stok']; ?></b></p>
    <form method="post">
        <label>Jumlah Tambah:</label>
        <input type="number" name="jumlah" min="1" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>
</body>
</html>

<?php
session_start();
require 'function.php'; // koneksi + query function

// Pastikan hanya Owner/Admin yang bisa akses
if (!in_array($_SESSION['role'], ['Owner', 'Admin'])) {
    echo "Akses ditolak!";
    exit;
}

// Ambil semua barang untuk pilihan
$barang = query("SELECT * FROM barang ORDER BY nama_barang ASC");

// Proses form submit
if (isset($_POST['submit'])) {
    $id_barang = $_POST['id_barang'];
    $tambah_stok = intval($_POST['tambah_stok']);

    // Ambil stok saat ini
    $current = query("SELECT stok FROM barang WHERE id_barang='$id_barang'");
    $new_stok = $current[0]['stok'] + $tambah_stok;

    // Update stok
    mysqli_query($conn, "UPDATE barang SET stok='$new_stok' WHERE id_barang='$id_barang'");
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Stok Barang</title>
</head>
<body>
    <h2>Tambah Stok Barang</h2>
    <form method="post">
        <label>Pilih Barang:</label><br>
        <select name="id_barang" required>
            <?php foreach($barang as $b): ?>
                <option value="<?= $b['id_barang']; ?>"><?= $b['nama_barang']; ?> (Stok: <?= $b['stok']; ?>)</option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Jumlah Stok Baru:</label><br>
        <input type="number" name="tambah_stok" min="1" required><br><br>

        <button type="submit" name="submit">Tambah Stok</button>
    </form>
    <br>
    <a href="index.php">Kembali</a>
</body>
</html>

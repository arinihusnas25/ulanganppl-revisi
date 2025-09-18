<?php
require "function.php";

if (!isset($_GET['id'])) {
    die("ID penjualan tidak ditemukan!");
}

$id = intval($_GET['id']);

$penjualan = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT penjualan.id_jual, penjualan.jumlah_beli, penjualan.waktu_perubahan,
           barang.nama_barang, barang.harga, pembeli.nama_pembeli, pembeli.alamat
    FROM penjualan
    JOIN barang ON penjualan.id_barang = barang.id_barang
    JOIN pembeli ON penjualan.id_pembeli = pembeli.id_pembeli
    WHERE penjualan.id_jual = $id
"));

if (!$penjualan) {
    die("Data penjualan tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan</title>
    <style>
        /* ===== Umum ===== */
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(135deg, #ffcce6, #ffd6eb);
            margin: 0;
            padding: 0;
            color: #444;
            text-align: center;
        }

        /* ===== Judul ===== */
        h1 {
            color: #d63384;
            margin: 30px 0 15px;
            font-size: 32px;
            font-weight: 700;
        }

        /* ===== Navbar ===== */
        nav {
            background: linear-gradient(90deg, #ff9ad5, #ffb6e6);
            padding: 14px;
            border-radius: 12px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            margin: 0 auto 25px;
            display: inline-block;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            text-decoration: underline;
            color: #ffeef8;
        }

        /* ===== Subjudul ===== */
        h3 {
            color: #b30059;
            margin-top: 30px;
            font-size: 20px;
        }

        /* ===== Tabel ===== */
        table {
            margin: 25px auto;
            border-collapse: collapse;
            width: 75%;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        th, td {
            border: none;
            padding: 16px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: linear-gradient(90deg, #ff9ad5, #b8c1ff);
            color: white;
            text-align: center;
            width: 35%;
        }

        tr:nth-child(even) {
            background-color: #fff6fb;
        }

        tr:hover {
            background-color: #ffe6f0;
        }

        /* ===== Link Aksi ===== */
        td a {
            color: #5a8dff;
            text-decoration: none;
            font-weight: 600;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* ===== Tombol Kembali ===== */
        .btn-back {
            display: inline-block;
            margin: 30px 0 50px;
            padding: 12px 20px;
            background: linear-gradient(90deg, #7abaff, #b8c1ff);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        }

        .btn-back:hover {
            background: linear-gradient(90deg, #5a8dff, #9faaff);
        }
    </style>
</head>
<body>
    <h1>Detail Penjualan</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="barang.php">Data Barang</a>
        <a href="pembeli.php">Data Pembeli</a>
        <a href="penjualan.php">Data Penjualan</a>
    </nav>

    <h3>Informasi Penjualan</h3>
    <table>
        <tr>
            <th>ID Jual</th>
            <td><?= $penjualan['id_jual']; ?></td>
        </tr>
        <tr>
            <th>Nama Barang</th>
            <td><?= $penjualan['nama_barang']; ?></td>
        </tr>
        <tr>
            <th>Harga Barang</th>
            <td>Rp <?= number_format($penjualan['harga'], 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Jumlah Beli</th>
            <td><?= $penjualan['jumlah_beli']; ?></td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td><b>Rp <?= number_format($penjualan['jumlah_beli'] * $penjualan['harga'], 0, ',', '.'); ?></b></td>
        </tr>
        <tr>
            <th>Nama Pembeli</th>
            <td><?= $penjualan['nama_pembeli']; ?></td>
        </tr>
        <tr>
            <th>Alamat Pembeli</th>
            <td><?= $penjualan['alamat']; ?></td>
        </tr>
        <tr>
            <th>Waktu Transaksi</th>
            <td><?= $penjualan['waktu_perubahan']; ?></td>
        </tr>
        <tr>
            <th>Aksi</th>
            <td>
                <a href="edit.php?id=<?= $penjualan['id_jual']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?= $penjualan['id_jual']; ?>" 
                   onclick="return confirm('Yakin mau hapus data ini?');">Hapus</a>
            </td>
        </tr>
    </table>

    <a href="index.php" class="btn-back">← Kembali</a>
</body>
</html>

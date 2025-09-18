<?php
session_start();
require "function.php";

// Pastikan role sudah ada
if (!isset($_SESSION['role'])) {
    echo "Silakan login dulu!";
    exit;
}

$role = strtolower($_SESSION['role']);

// Inventori dilarang akses
if ($role == 'inventori') {
    echo "Akses ditolak! Halaman ini bukan untuk Inventori";
    exit;
}

// Ambil data penjualan
$penjualan = query("SELECT penjualan.id_jual, barang.nama_barang, pembeli.nama_pembeli, 
                    penjualan.jumlah_beli, penjualan.waktu_perubahan
                    FROM penjualan
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    JOIN pembeli ON penjualan.id_pembeli = pembeli.id_pembeli
                    ORDER BY penjualan.id_jual DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Penjualan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f8c8dc;
            color: #333;
        }

        /* Navbar */
        .navbar {
            text-align: center;
            background: transparent;
            padding: 20px;
        }
        .navbar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .navbar ul li {
            display: inline-block;
            margin: 0 15px;
        }
        .navbar ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: 0.3s;
        }
        .navbar ul li a:hover {
            color: #6a11cb;
        }

        h1 {
            text-align: center;
            margin: 10px 0;
            color: #333;
        }

        .container {
            width: 90%;
            margin: 30px auto;
        }

        a.btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        a.btn:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        table th, table td {
            padding: 14px;
            text-align: center;
            font-size: 14px;
        }
        table th {
            background: linear-gradient(135deg, #fbc2eb, #a6c1ee);
            color: #fff;
            font-weight: 600;
        }
        table tr:nth-child(even) {
            background: #fefefe;
        }
        table tr:nth-child(odd) {
            background: #f9f9f9;
        }
        table tr:hover {
            background: #f1f1f1;
        }

        .aksi a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .aksi a:hover {
            text-decoration: underline;
            color: #a30d5d;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>Data Penjualan</h1>
        <ul>
            <li><a href="index.php">Home</a></li> |
            <li><a href="login.php">Login</a></li> |
            <li><a href="logout.php">Logout</a></li> 
        </ul>
        <hr>
    </div>

    <div class="container">
        <!-- Tombol tambah penjualan: hanya untuk admin & kasir -->
        <?php if ($role == 'Admin' || $role == 'Kasir'): ?>
            <a href="tambahpenjualan.php" class="btn">➕ Tambah Penjualan</a>
        <?php endif; ?>

        <table>
            <tr>
                <th>ID Jual</th>
                <th>Barang</th>
                <th>Pembeli</th>
                <th>Jumlah</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
            <?php foreach($penjualan as $row): ?>
            <tr>
                <td><?= $row['id_jual']; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['nama_pembeli']; ?></td>
                <td><?= $row['jumlah_beli']; ?></td>
                <td><?= $row['waktu_perubahan']; ?></td>
                <td class="aksi">
                    <a href="detailpenjualan.php?id=<?= $row['id_jual']; ?>">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>
</html>

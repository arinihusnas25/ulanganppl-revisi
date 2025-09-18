<?php
require 'function.php';

session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$role     = $_SESSION['role'];

// Query data
$dataJoin = query("
    SELECT pen.id_jual, p.id_pembeli, p.nama_pembeli, b.id_barang, b.nama_barang, b.harga, b.stok 
    FROM penjualan pen 
    JOIN pembeli p ON pen.id_pembeli = p.id_pembeli 
    JOIN barang b ON pen.id_barang = b.id_barang
");

$dataBarang  = query("SELECT * FROM barang");
$dataPembeli = query("SELECT * FROM pembeli");
$dataJual    = query("SELECT * FROM penjualan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9cde3; /* pink muda */
            color: #333;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            font-size: 26px;
            color: #333;
        }

        h3 {
            text-align: center;
            margin-top: 20px;
            margin-bottom: 10px;
            color: #444;
        }

        hr {
            width: 80%;
            margin: 20px auto;
            border: none;
            height: 1px;
            background: #d99ac4;
        }

        ul {
            list-style: none;
            padding: 0;
            text-align: center;
        }

        ul li {
            display: inline-block;
            margin: 8px 12px;
        }

        ul li a {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
            color: #fff;
            transition: transform .2s, box-shadow .2s;
        }

        ul li a:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,.2);
        }

        .table-container {
            width: 85%;
            margin: 25px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px 14px;
            text-align: center;
        }

        table th {
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
            color: #fff;
            font-weight: 600;
            font-size: 15px;
        }

        table tr:nth-child(even) {
            background-color: #fafafa;
        }

        table td {
            font-size: 14px;
            color: #333;
        }

        table td a {
            color: #4a90e2;
            font-weight: 600;
            text-decoration: none;
        }

        table td a:hover {
            text-decoration: underline;
        }

        a[href="logout.php"] {
            display: block;
            width: 100px;
            margin: 30px auto;
            padding: 10px;
            text-align: center;
            background: #f06292;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            transition: background .3s;
        }

        a[href="logout.php"]:hover {
            background: #ec407a;
        }
    </style>
</head>
<body>
    <h2>Selamat Datang, <?= $username; ?> (<?= ucfirst($role); ?>)</h2>
    <hr>

    <?php if ($role == "Owner"): ?>
        <h3>Menu Owner</h3>
        <ul>
            <li><a href="penjualan.php">Penjualan</a></li>
            <li><a href="pembeli.php">Pembeli</a></li>
            <li><a href="tambahpembeli.php">+ Tambah Pembeli</a></li>
            <li><a href="barang.php">Barang</a></li>
            <li><a href="tambahbarang.php">+ Barang</a></li>
            <li><a href="tambah_stok_barang.php">+ Stok Barang</a></li>
        </ul>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID Penjualan</th>
                    <th>Nama Pembeli</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
                <?php foreach ($dataJoin as $row): ?>
                    <tr>
                        <td><?= $row['id_jual']; ?></td>
                        <td><?= $row['nama_pembeli']; ?></td>
                        <td><?= $row['nama_barang']; ?></td>
                        <td><?= $row['harga']; ?></td>
                        <td><?= $row['stok']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php elseif ($role == "Admin"): ?>
        <h3>Menu Admin</h3>
        <ul>
            <li><a href="penjualan.php">Penjualan</a></li>
            <li><a href="pembeli.php">+ Pembeli</a></li>
            <li><a href="tambah_stok_pembeli.php">+ Stok Pembeli</a></li>
        </ul>

        <div class="table-container">
           <table>
    <tr>
        <th>ID Pembeli</th>
        <th>Nama Pembeli</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($dataPembeli as $p): ?>
        <tr>
            <td><?= $p['id_pembeli']; ?></td>
            <td><?= $p['nama_pembeli']; ?></td>
            <td><?= $p['stok']; ?></td>
            <td>
                <a href="tambah_stok_pembeli.php?id=<?= $p['id_pembeli']; ?>">Tambah Stok</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

        </div>

    <?php elseif ($role == "Kasir"): ?>
        <h3>Menu Kasir</h3>
        <ul>
            <li><a href="penjualan.php">Lihat Penjualan</a></li>
            <li><a href="tambahpenjualan.php">+ Penjualan</a></li>
        </ul>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID Penjualan</th>
                    <th>ID Pembeli</th>
                    <th>ID Barang</th>
                </tr>
                <?php foreach ($dataJual as $j): ?>
                    <tr>
                        <td><?= $j['id_jual']; ?></td>
                        <td><?= $j['id_pembeli']; ?></td>
                        <td><?= $j['id_barang']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php elseif ($role == "Suplier"): ?>
        <h3>Menu Suplier</h3>
        <ul>
            <li><a href="barang.php">Lihat Barang</a></li>
            <li><a href="tambah_stok_barang.php">+ Stok</a></li>
        </ul>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
                <?php foreach ($dataBarang as $b): ?>
                    <tr>
                        <td><?= $b['id_barang']; ?></td>
                        <td><?= $b['nama_barang']; ?></td>
                        <td><?= $b['harga']; ?></td>
                        <td><?= $b['stok']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

    <?php else: ?>
        <p style="text-align:center;">Role tidak dikenali.</p>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</body>
</html>

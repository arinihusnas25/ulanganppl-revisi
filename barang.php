<?php
session_start();
require "function.php";

// Cek role login
if (!isset($_SESSION['role'])) {
    echo "Silakan login dulu!";
    exit;
}

$role = $_SESSION['role'];

// Kasir tidak boleh masuk ke barang
if ($role == 'Kasir') {
    echo "Akses ditolak! Halaman ini tidak untuk Kasir";
    exit;
}

// Query data barang
$keyword = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $keyword = mysqli_real_escape_string($conn, $_GET['search']);
    $barang = query("SELECT * FROM barang 
        WHERE id_barang LIKE '%$keyword%'
        OR nama_barang LIKE '%$keyword%'
        OR harga LIKE '%$keyword%'
        OR stok LIKE '%$keyword%'");
} else {
    $barang = query("SELECT * FROM barang");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
        <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8c6d8;
            color: #333;
        }

        .navbar {
            text-align: center;
            padding: 20px;
        }

        .navbar h1 {
            margin: 0 0 15px;
            font-size: 28px;
            font-weight: 700;
            color: #222;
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
            color: #222;
            font-weight: 500;
            font-size: 15px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            text-decoration: underline;
        }

        hr {
            margin: 15px auto;
            width: 95%;
            border: none;
            border-top: 1px solid #ccc;
        }

        .container {
            width: 90%;
            margin: 30px auto;
            text-align: center;
        }

        .search-box {
            display: inline-flex;
            margin-bottom: 25px;
        }

        .search-box input[type="text"] {
            padding: 12px 15px;
            width: 280px;
            border-radius: 20px 0 0 20px;
            border: 1px solid #ccc;
            outline: none;
            font-size: 14px;
        }

        .search-box button {
            padding: 12px 20px;
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
            border: none;
            color: white;
            border-radius: 0 20px 20px 0;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .search-box button:hover {
            opacity: 0.9;
        }

        a.tambah {
            display: inline-block;
            margin-bottom: 20px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        a.tambah:hover {
            opacity: 0.9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            background: #fff;
        }

        table th, table td {
            padding: 14px;
            text-align: center;
            font-size: 14px;
        }

        table th {
            background: linear-gradient(135deg, #a18cd1, #fbc2eb);
            color: white;
            font-weight: 600;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #f1f1f1;
        }
    </style>

  <div class="navbar">
    <h1>Data Barang</h1>
    <ul>
      <li><a href="index.php">Home</a></li> |
      <li><a href="login.php">Login</a></li> |
      <li><a href="logout.php">Logout</a></li>
    </ul>
    <hr>
  </div>

  <div class="container">
    <form class="search-box" method="get">
      <input type="text" name="search" placeholder="Cari barang..." value="<?= htmlspecialchars($keyword); ?>">
      <button type="submit">Cari</button>
    </form>

    <?php if ($role == 'Owner'): ?>
      <a href="tambahbarang.php" class="tambah">+ Tambah Barang</a>
    <?php endif; ?>

    <table>
      <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Harga</th>
        <th>Stok</th>
        <?php if ($role != 'kasir'): ?>
          <th>Aksi</th>
        <?php endif; ?>
      </tr>
      <?php if (count($barang) > 0): ?>
        <?php foreach($barang as $row): ?>
        <tr>
          <td><?= $row['id_barang']; ?></td>
          <td><?= $row['nama_barang']; ?></td>
          <td><?= $row['harga']; ?></td>
          <td><?= $row['stok']; ?></td>
          <td>
            <a href="detail_barang.php?id=<?= $row['id_barang']; ?>">Detail</a>
          </td>
          <td>
            <?php if ($role == 'Owner'): ?>
              <a href="editbarang.php?id=<?= $row['id_barang']; ?>" class="btn-warning">Edit</a>
              <a href="hapusbarang.php?id=<?= $row['id_barang']; ?>" class="btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
              <a href="tambahstok.php?id=<?= $row['id_barang']; ?>" class="btn-success">+ Stok</a>
            <?php elseif ($role == 'admin' || $role == 'suplier'): ?>
              <a href="tambahstok.php?id=<?= $row['id_barang']; ?>" class="btn-success">+ Stok</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5">Data tidak ditemukan</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>

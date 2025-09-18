<?php
session_start();
require "function.php";

// Cek role login
if (!isset($_SESSION['role'])) {
    echo "Silakan login dulu!";
    exit;
}

$role = strtolower($_SESSION['role']);

// Kasir & Inventori tidak boleh masuk
if ($role == 'Kasir' || $role == 'Suplier') {
    echo "Akses ditolak! Halaman ini bukan untuk Kasir/Inventori";
    exit;
}

// Ambil data pembeli
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
if ($keyword) {
    $pembeli = query("
        SELECT * FROM pembeli
        WHERE nama_pembeli LIKE '%$keyword%'
           OR no_hp LIKE '%$keyword%'
           OR alamat LIKE '%$keyword%'
           OR id_pembeli LIKE '%$keyword%'
        ORDER BY id_pembeli DESC
    ");
} else {
    $pembeli = query("SELECT * FROM pembeli ORDER BY id_pembeli DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Pembeli</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
   <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      background: #f8c8dc; /* pink pastel */
      color: #333;
      padding: 20px;
    }

    /* Judul */
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #444;
    }

    /* Navbar */
    nav {
      text-align: center;
      margin-bottom: 20px;
    }

    nav a {
      text-decoration: none;
      color: #444;
      font-weight: 500;
      margin: 0 10px;
      transition: 0.3s;
    }

    nav a:hover {
      color: #ff4d6d;
    }

    hr {
      margin-bottom: 20px;
    }

    /* Form pencarian */
    form {
      text-align: center;
      margin-bottom: 20px;
    }

    form input[type="text"] {
      padding: 10px;
      width: 280px;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      transition: 0.3s;
    }

    form input[type="text"]:focus {
      border-color: #66a6ff;
      box-shadow: 0 0 8px rgba(102,166,255,0.5);
    }

    form button {
      padding: 10px 15px;
      border: none;
      border-radius: 10px;
      margin-left: 5px;
      background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    form button:hover {
      background: linear-gradient(135deg, #66a6ff 0%, #89f7fe 100%);
      transform: scale(1.05);
    }

    /* Tombol Tambah Pembeli */
    a button {
      display: inline-block;
      padding: 10px 15px;
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    a button:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }

    /* Tabel */
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 12px 15px;
      text-align: center;
    }

    table th {
      background: linear-gradient(135deg, #a6c1ee 0%, #fbc2eb 100%);
      color: #444;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    table tr:hover {
      background: #f1f1f1;
    }

    table a {
      text-decoration: none;
      color: #66a6ff;
      font-weight: bold;
      transition: 0.3s;
    }

    table a:hover {
      color: #ff4d6d;
    }
  </style>

  <h1>Data Pembeli</h1>

  <nav>
    <a href="index.php">Home</a> |
    <a href="login.php">Login</a>
    <a href="logout.php">Logout</a>
  </nav>
  <hr>

  <!-- Form Pencarian -->
  <form method="GET" action="pembeli.php">
    <input type="text" name="keyword" placeholder="Cari nama / ID / no hp / alamat..." value="<?= htmlspecialchars($keyword); ?>">
    <button type="submit">Cari</button>
  </form>

  <!-- Tombol tambah hanya untuk superadmin & admin -->
  <?php if ($role == 'superadmin' || $role == 'admin'): ?>
    <a href="tambahpembeli.php"><button type="button">Tambah Pembeli</button></a>
  <?php endif; ?>

  <table>
    <tr>
      <th>ID</th>
      <th>Nama Pembeli</th>
      <th>No HP</th>
      <th>Alamat</th>
      <th>Aksi</th>
    </tr>
    <?php if (count($pembeli) > 0): ?>
      <?php foreach($pembeli as $row): ?>
      <tr>
        <td><?= $row['id_pembeli']; ?></td>
        <td><?= htmlspecialchars($row['nama_pembeli']); ?></td>
        <td><?= htmlspecialchars($row['no_hp']); ?></td>
        <td><?= htmlspecialchars($row['alamat']); ?></td>
        <td><a href="detail_pembeli.php?id=<?= $row['id_pembeli']; ?>">Detail</a></td>
        <td><a href="tambah_stok_pembeli.php?id=<?= $row['id_pembeli']; ?>">Tambah Stok</a></td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="5">Data tidak ditemukan</td></tr>
    <?php endif; ?>
  </table>
</body>
</html>

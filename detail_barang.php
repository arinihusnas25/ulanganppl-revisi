<?php
session_start();
require "function.php";

// Cek role login
if (!isset($_SESSION['role'])) {
    echo "Silakan login dulu!";
    exit;
}

$role = $_SESSION['role'];

// Ambil id dari URL
if (!isset($_GET['id'])) {
    echo "Barang tidak ditemukan!";
    exit;
}

$id_barang = mysqli_real_escape_string($conn, $_GET['id']);

// Query detail barang
$barang = query("SELECT * FROM barang WHERE id_barang = '$id_barang'");
if (!$barang || count($barang) == 0) {
    echo "Data barang tidak ada!";
    exit;
}

$data = $barang[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Barang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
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
          width: 60%;
          margin: 30px auto;
          background: #fff;
          border-radius: 14px;
          box-shadow: 0 4px 12px rgba(0,0,0,0.15);
          padding: 30px;
          text-align: center;
      }

      .container h2 {
          margin-bottom: 20px;
          color: #222;
      }

      .detail {
          text-align: left;
          margin: 20px auto;
          width: 80%;
      }

      .detail p {
          font-size: 15px;
          margin: 10px 0;
      }

      .btn {
          display: inline-block;
          margin-top: 20px;
          padding: 12px 20px;
          background: linear-gradient(135deg, #a18cd1, #fbc2eb);
          color: white;
          text-decoration: none;
          border-radius: 12px;
          font-weight: 600;
          transition: 0.3s;
      }

      .btn:hover {
          opacity: 0.9;
      }
  </style>
</head>
<body>
  <div class="navbar">
    <h1>Detail Barang</h1>
    <ul>
      <li><a href="index.php">Home</a></li> |
      <li><a href="barang.php">Data Barang</a></li> |
      <li><a href="logout.php">Logout</a></li>
    </ul>
    <hr>
  </div>

  <div class="container">
    <h2><?= htmlspecialchars($data['nama_barang']); ?></h2>
    <div class="detail">
        <p><strong>ID Barang:</strong> <?= $data['id_barang']; ?></p>
        <p><strong>Nama Barang:</strong> <?= $data['nama_barang']; ?></p>
        <p><strong>Harga:</strong> Rp <?= number_format($data['harga'], 0, ',', '.'); ?></p>
        <p><strong>Stok:</strong> <?= $data['stok']; ?></p>
    </div>
    <a href="barang.php" class="btn">Kembali</a>
  </div>
</body>
</html>

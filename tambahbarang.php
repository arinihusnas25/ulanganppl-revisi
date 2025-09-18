<?php
require "function.php";

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO barang (nama_barang, harga, stok) VALUES ('$nama', '$harga', '$stok')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Data barang berhasil ditambahkan!');
                document.location.href = 'barang.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah data barang!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: #ffd6e9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* === Navbar === */
        .navbar {
            text-align: center;
            padding: 20px;
        }

        .navbar h1 {
            margin: 5px 0 15px;
            font-size: 28px;
            font-weight: 700;
            color: #333;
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
            font-size: 15px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            color: #d63384;
        }

        hr {
            margin: 15px auto;
            width: 95%;
            border: none;
            border-top: 1px solid #ccc;
        }

        /* === Form Card === */
        .form-container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #d63384;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #d63384;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 2px solid #f8a5c2;
            border-radius: 8px;
            outline: none;
            margin-bottom: 18px;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #d63384;
            background: #fff0f6;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #6a11cb;
            font-size: 14px;
            text-decoration: none;
            font-weight: 500;
        }

        .back:hover {
            color: #2575fc;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <h1>Tambah Barang</h1>
        <ul>
            <li><a href="index.php">Home</a></li> |
            <li><a href="barang.php">Data Barang</a></li> |
            <li><a href="pembeli.php">Data Pembeli</a></li> |
            <li><a href="penjualan.php">Data Penjualan</a></li> |
            <li><a href="logout.php">Logout</a></li> |
        </ul>
        <hr>
    </div>

    <!-- Form -->
    <div class="form-container">
        <h2>Form Tambah Barang</h2>
        <form method="post">
            <label>Nama Barang:</label>
            <input type="text" name="nama_barang" required>
            
            <label>Harga:</label>
            <input type="number" name="harga" required>
            
            <label>Stok:</label>
            <input type="number" name="stok" required>
            
            <button type="submit" name="submit">Simpan</button>
        </form>
        <a href="barang.php" class="back">← Kembali ke Data Barang</a>
    </div>
</body>
</html>

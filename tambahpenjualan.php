<?php
session_start();
if  ($_SESSION['role'] != 'Kasir') {
    echo "AKses ditolak! Halaman ini hanya untuk Kasir";
    exit;
}
require "function.php";

// Ambil data barang & pembeli buat dropdown
$barang = mysqli_query($conn, "SELECT * FROM barang");
$pembeli = mysqli_query($conn, "SELECT * FROM pembeli");

if (isset($_POST["submit"])) {
    $id_barang   = $_POST["id_barang"];
    $id_pembeli  = $_POST["id_pembeli"];
    $jumlah      = $_POST["jumlah_beli"];

    $query = "INSERT INTO penjualan (id_barang, id_pembeli, jumlah_beli, waktu_perubahan) 
              VALUES ('$id_barang', '$id_pembeli', '$jumlah', NOW())";

    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "
        <script>
            alert('Data penjualan berhasil ditambahkan!');
            document.location.href = 'penjualan.php';
        </script>";
    } else {
        echo "
        <script>
            alert('Data penjualan gagal ditambahkan!');
            document.location.href = 'penjualan.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penjualan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(135deg, #ffffff, #e0c3fc, #8ec5fc);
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
            font-size: 26px;
            font-weight: 600;
            color: #5a189a;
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
            color: #5a189a;
            font-weight: 500;
            font-size: 15px;
            transition: 0.3s;
        }

        .navbar ul li a:hover {
            color: #3f37c9;
        }

        hr {
            margin: 15px auto;
            width: 95%;
            border: none;
            border-top: 1px solid #ccc;
        }

        /* === Form === */
        .form-container {
            width: 400px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #5a189a;
            font-weight: 600;
        }

        label {
            font-weight: 600;
            color: #5a189a;
            display: block;
            margin-bottom: 6px;
            text-align: left;
        }

        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #b197fc;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        select:focus, input:focus {
            border-color: #3f37c9;
            box-shadow: 0 0 6px rgba(63,55,201,0.3);
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Tambah Penjualan</h1>
        <ul>
            <li><a href="index.php">Home</a></li> |
            <li><a href="barang.php">Data Barang</a></li> |
            <li><a href="pembeli.php">Data Pembeli</a></li> |
            <li><a href="penjualan.php">Data Penjualan</a></li> |
            <li><a href="logout.php">Logout</a></li> |
        </ul>
        <hr>
    </div>

    <div class="form-container">
        <h2>Form Penjualan</h2>
        <form action="" method="post">
            <label for="id_barang">Pilih Barang :</label>
            <select name="id_barang" id="id_barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php while ($row = mysqli_fetch_assoc($barang)) : ?>
                    <option value="<?= $row['id_barang']; ?>">
                        <?= $row['nama_barang']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="id_pembeli">Pilih Pembeli :</label>
            <select name="id_pembeli" id="id_pembeli" required>
                <option value="">-- Pilih Pembeli --</option>
                <?php while ($row = mysqli_fetch_assoc($pembeli)) : ?>
                    <option value="<?= $row['id_pembeli']; ?>">
                        <?= $row['nama_pembeli']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="jumlah_beli">Jumlah Beli :</label>
            <input type="number" name="jumlah_beli" id="jumlah_beli" required>

            <button type="submit" name="submit" class="btn btn-primary">Tambah</button>
        </form>
    </div>
</body>
</html>

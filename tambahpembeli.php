<?php
require "function.php";

if (isset($_POST['submit'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_pembeli']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $query = "INSERT INTO pembeli (nama_pembeli, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>
                alert('Data pembeli berhasil ditambahkan!');
                document.location.href = 'pembeli.php';
              </script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambah data pembeli!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembeli</title>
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
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #5a189a;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #b197fc;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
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
            margin-bottom: 10px;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            background: #ccc;
            color: #333;
        }

        .btn-secondary:hover {
            background: #999;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Tambah Pembeli</h1>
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
        <h2>Form Pembeli</h2>
        <form method="post">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required>

            <label>No HP</label>
            <input type="text" name="no_hp">

            <label>Alamat</label>
            <input type="text" name="alamat">

            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
            <a href="pembeli.php"><button type="button" class="btn btn-secondary">Batal</button></a>
        </form>
    </div>
</body>
</html>

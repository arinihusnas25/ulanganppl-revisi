<?php
session_start();
if  ($_SESSION['role'] != 'Owner') {
    echo "AKses ditolak! Halaman ini hanya untuk Admin";
    exit;
}

require "function.php";

if (!isset($_GET['id'])) {
    die("ID penjualan tidak ditemukan!");
}

$id = intval($_GET['id']);
$penjualan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM penjualan WHERE id_jual = $id"));

if (!$penjualan) {
    die("Data penjualan tidak ditemukan!");
}

$barang = query("SELECT * FROM barang");
$pembeli = query("SELECT * FROM pembeli");

if (isset($_POST['submit'])) {
    $id_barang = $_POST['id_barang'];
    $id_pembeli = $_POST['id_pembeli'];
    $jumlah = $_POST['jumlah_beli'];

    $query = "UPDATE penjualan 
              SET id_barang = '$id_barang', 
                  id_pembeli = '$id_pembeli', 
                  jumlah_beli = '$jumlah', 
                  waktu_perubahan = NOW()
              WHERE id_jual = $id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); 
              window.location.href='detail_penjualan.php?id=$id';</script>";
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penjualan</title>
    <style>
        * {margin:0; padding:0; box-sizing:border-box;}

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8c6dc;  /* warna pink pastel */
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg,#fbc2eb 0%,#a6c1ee 100%);
            color: #333;
            text-align: center;
            padding: 25px;
        }

        .header h1 {
            font-size: 1.8em;
            font-weight: 700;
        }

        .nav {
            text-align: center;
            background: #f3aed2;
            padding: 10px;
        }

        .nav a {
            text-decoration: none;
            color: #333;
            margin: 0 8px;
            font-weight: 500;
        }

        .nav a:hover {
            color: #007bff;
        }

        .content {
            padding: 30px;
        }

        .section-title {
            font-size: 1.4em;
            margin-bottom: 20px;
            color: #555;
            border-bottom: 2px solid #f3aed2;
            display: inline-block;
            padding-bottom: 5px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            display: inline-block;
        }

        select, input[type="number"] {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ddd;
            background: #fdfdfd;
            transition: all .2s;
            width: 100%;
        }

        select:focus, input[type="number"]:focus {
            border-color: #a6c1ee;
            outline: none;
        }

        .form-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 12px 25px;
            border: none;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            color: white;
            background: linear-gradient(135deg,#a6c1ee 0%,#fbc2eb 100%);
            text-align: center;
            text-decoration: none;
            transition: all .3s;
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #ccc;
            color: #333;
        }

        .btn-secondary:hover {
            background: #bbb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Penjualan</h1>
        </div>

        <nav class="nav">
            <a href="index.php">Home</a> |
            <a href="penjualan.php">Data Penjualan</a>
        </nav>

        <div class="content">
            <h3 class="section-title">Form Edit</h3>
            <form method="post">
                <div>
                    <label>Barang:</label>
                    <select name="id_barang" required>
                        <?php foreach ($barang as $b): ?>
                            <option value="<?= $b['id_barang']; ?>" 
                                <?= $b['id_barang'] == $penjualan['id_barang'] ? 'selected' : ''; ?>>
                                <?= $b['nama_barang']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Pembeli:</label>
                    <select name="id_pembeli" required>
                        <?php foreach ($pembeli as $p): ?>
                            <option value="<?= $p['id_pembeli']; ?>" 
                                <?= $p['id_pembeli'] == $penjualan['id_pembeli'] ? 'selected' : ''; ?>>
                                <?= $p['nama_pembeli']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Jumlah Beli:</label>
                    <input type="number" name="jumlah_beli" value="<?= $penjualan['jumlah_beli']; ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn">Simpan</button>
                    <a href="detail_penjualan.php?id=<?= $id; ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
require "function.php";

if (!isset($_GET['id'])) {
    die("ID pembeli tidak ditemukan!");
}

$id = intval($_GET['id']);

$pembeli = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT nama_pembeli, no_hp, alamat
    FROM pembeli
    WHERE id_pembeli = $id
"));

if (!$pembeli) {
    die("Data pembeli tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembeli</title>
    <!-- CSS tema pink pastel -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: "Poppins", Arial, sans-serif;
            background: linear-gradient(135deg, #ffcce6, #ffd6eb);
            min-height: 100vh;
            padding: 20px;
            color: #444;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #ff9ad5, #ffb6e6);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2em;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .nav {
            background: #ffb6e6;
            padding: 15px 20px;
            text-align: center;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .nav a:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .content {
            padding: 30px;
        }

        .section-title {
            color: #d63384;
            font-size: 1.5em;
            margin-bottom: 20px;
            border-bottom: 3px solid #ff9ad5;
            display: inline-block;
            padding-bottom: 5px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        .info-table th {
            background: linear-gradient(135deg, #ff9ad5, #b8c1ff);
            color: white;
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            width: 150px;
        }

        .info-table td {
            padding: 14px 16px;
            background: #fff6fb;
            border-bottom: 1px solid #ffe3f3;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-table tr:hover td {
            background: #ffe6f0;
            transition: all 0.3s ease;
        }

        .back-button {
            background: linear-gradient(90deg, #7abaff, #b8c1ff);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(122,186,255,0.3);
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(122,186,255,0.4);
        }

        @media (max-width: 768px) {
            .container { margin: 10px; border-radius: 12px; }
            .content { padding: 20px; }
            .info-table th, .info-table td { padding: 10px; font-size: 0.9em; }
            .nav a { margin: 5px; display: inline-block; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Detail Pembeli</h1>
        </div>
        
        <nav class="nav">
            <a href="index.php">Home</a>
            <a href="pembeli.php">Data Pembeli</a>
        </nav>

        <div class="content">
            <h3 class="section-title">Informasi Pembeli</h3>
            <table class="info-table">
                <tr>
                    <th>Nama</th>
                    <td><?= $pembeli['nama_pembeli']; ?></td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td><?= $pembeli['no_hp']; ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= $pembeli['alamat']; ?></td>
                </tr>
            </table>

            <a href="pembeli.php"><button class="back-button">← Kembali</button></a>
        </div>
    </div>
</body>
</html>

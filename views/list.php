<?php
include_once "controllers/BukuController.php";
$controller = new BukuController();
$data = $controller->model->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 20px;
        }
        .container {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        h2 {
            background: linear-gradient(to right, #2c3e50, #4a5f73);
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 28px;
            letter-spacing: 2px;
        }
        .btn-tambah {
            display: inline-block;
            margin: 25px 35px;
            background: linear-gradient(to right, #28a745, #20c997);
            color: white;
            padding: 12px 28px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 15px;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            transition: all 0.3s ease;
        }
        .btn-tambah:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
        }
        table {
            width: 94%;
            margin: 0 auto 35px;
            border-collapse: separate;
            border-spacing: 0 12px;
        }
        th {
            background: #3498db;
            color: white;
            padding: 18px;
            text-align: center;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        th:first-child { border-top-left-radius: 10px; }
        th:last-child { border-top-right-radius: 10px; }
        td {
            padding: 18px;
            text-align: center;
            background: #f8f9fa;
            font-size: 15px;
            border-top: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
        }
        td:first-child { border-left: 1px solid #dee2e6; border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        td:last-child { border-right: 1px solid #dee2e6; border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        tr:hover td {
            background: #eef5ff;
        }
        .edit {
            background: linear-gradient(to right, #f39c12, #f1c40f);
            color: white;
            padding: 8px 18px;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            margin: 0 4px;
            display: inline-block;
            transition: all 0.2s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .hapus {
            background: linear-gradient(to right, #e74c3c, #c0392b);
            color: white;
            padding: 8px 18px;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            margin: 0 4px;
            display: inline-block;
            transition: all 0.2s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
        .edit:hover, .hapus:hover {
            transform: scale(1.08);
        }
        .harga {
            font-weight: bold;
            color: #27ae60;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 DAFTAR BUKU</h2>
    <a href="views/tambah.php" class="btn-tambah">➕ Tambah Buku Baru</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penerbit</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php while($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><strong><?= $no++; ?></strong></td>
            <td><strong><?= $row['judul']; ?></strong></td>
            <td><?= $row['nama_penerbit']; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td class="harga">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
            <td><?= $row['stok']; ?> Pcs</td>
            <td>
                <a href="views/edit.php?id=<?= $row['id']; ?>" class="edit">✏️ Edit</a>
                <a href="index.php?hapus=<?= $row['id']; ?>" class="hapus">🗑️ Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
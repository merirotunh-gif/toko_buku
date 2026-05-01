<?php
include_once "../controllers/BukuController.php";
$controller = new BukuController();

if(isset($_POST['simpan'])) {
    $controller->model->create(
        $_POST['judul'],
        $_POST['id_penerbit'],
        $_POST['id_kategori'],
        $_POST['harga'],
        $_POST['stok']
    );
    header("Location: ../index.php");
}

// Ambil data buat dropdown
$penerbit = $controller->model->getPenerbit();
$kategori = $controller->model->getKategori();
?>

<h2>Tambah Data Buku</h2>
<form method="POST">
    Judul Buku : <br>
    <input type="text" name="judul" required>
    <br><br>

    Penerbit : <br>
    <select name="id_penerbit" required>
        <option value="">-- Pilih Penerbit --</option>
        <?php while($p = $penerbit->fetch_assoc()) { ?>
        <option value="<?= $p['id']; ?>"><?= $p['nama_penerbit']; ?></option>
        <?php } ?>
    </select>
    <br><br>

    Kategori : <br>
    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while($k = $kategori->fetch_assoc()) { ?>
        <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
        <?php } ?>
    </select>
    <br><br>

    Harga : <br>
    <input type="number" name="harga" required>
    <br><br>

    Stok : <br>
    <input type="number" name="stok" required>
    <br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
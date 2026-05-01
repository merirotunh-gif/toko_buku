<?php
include_once "../controllers/BukuController.php";
$controller = new BukuController();
$id = $_GET['id'];
$data = $controller->model->getById($id);
$row = $data->fetch_assoc();

if(isset($_POST['update'])) {
    $controller->model->update(
        $id,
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

<h2>Edit Data Buku</h2>
<form method="POST">
    Judul Buku : <br>
    <input type="text" name="judul" value="<?= $row['judul']; ?>" required>
    <br><br>

    Penerbit : <br>
    <select name="id_penerbit" required>
        <option value="">-- Pilih Penerbit --</option>
        <?php while($p = $penerbit->fetch_assoc()) { 
            $selected = ($row['id_penerbit'] == $p['id']) ? "selected" : "";
        ?>
        <option value="<?= $p['id']; ?>" <?= $selected; ?>><?= $p['nama_penerbit']; ?></option>
        <?php } ?>
    </select>
    <br><br>

    Kategori : <br>
    <select name="id_kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <?php while($k = $kategori->fetch_assoc()) {
            $selected = ($row['id_kategori'] == $k['id']) ? "selected" : "";
        ?>
        <option value="<?= $k['id']; ?>" <?= $selected; ?>><?= $k['nama_kategori']; ?></option>
        <?php } ?>
    </select>
    <br><br>

    Harga : <br>
    <input type="number" name="harga" value="<?= $row['harga']; ?>" required>
    <br><br>

    Stok : <br>
    <input type="number" name="stok" value="<?= $row['stok']; ?>" required>
    <br><br>

    <button type="submit" name="update">Update</button>
</form>
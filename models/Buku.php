<?php
class Buku {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua buku JOIN dengan penerbit dan kategori
    public function getAll() {
        $sql = "SELECT buku.*, penerbit.nama_penerbit, kategori.nama_kategori 
                FROM buku 
                LEFT JOIN penerbit ON buku.id_penerbit = penerbit.id
                LEFT JOIN kategori ON buku.id_kategori = kategori.id";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        return $this->conn->query("SELECT * FROM buku WHERE id=$id");
    }

    // Ambil data penerbit buat dropdown
    public function getPenerbit() {
        return $this->conn->query("SELECT * FROM penerbit");
    }

    // Ambil data kategori buat dropdown
    public function getKategori() {
        return $this->conn->query("SELECT * FROM kategori");
    }

    public function create($judul, $id_penerbit, $id_kategori, $harga, $stok) {
        return $this->conn->query("INSERT INTO buku(judul, id_penerbit, id_kategori, harga, stok) 
            VALUES('$judul', '$id_penerbit', '$id_kategori', '$harga', '$stok')");
    }

    public function update($id, $judul, $id_penerbit, $id_kategori, $harga, $stok) {
        return $this->conn->query("UPDATE buku SET 
            judul='$judul', 
            id_penerbit='$id_penerbit', 
            id_kategori='$id_kategori', 
            harga='$harga', 
            stok='$stok' 
            WHERE id=$id");
    }

    public function delete($id) {
        return $this->conn->query("DELETE FROM buku WHERE id=$id");
    }
}
?>
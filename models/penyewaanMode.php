<?php
class PenyewaModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        return $this->pdo->query("SELECT * FROM penyewa ORDER BY id_penyewa DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM penyewa WHERE id_penyewa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data) {
        $sql = "INSERT INTO penyewa (nama, no_telp, alamat, no_identitas) VALUES (:nama, :no_telp, :alamat, :no_identitas)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($data) {
        $sql = "UPDATE penyewa SET nama = :nama, no_telp = :no_telp, alamat = :alamat, no_identitas = :no_identitas WHERE id_penyewa = :id_penyewa";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function hapus($id) {
        $stmt = $this->pdo->prepare("DELETE FROM penyewa WHERE id_penyewa = ?");
        return $stmt->execute([$id]);
    }
}

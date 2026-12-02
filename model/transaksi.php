<?php
class TransaksiModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT t.*, p.nama AS nama_penyewa
                FROM transaksi t
                JOIN penyewa p ON t.id_penyewa = p.id_penyewa
                ORDER BY t.id_transaksi DESC";

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM transaksi WHERE id_transaksi = ?"
        );
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($data) {
        $sql = "INSERT INTO transaksi
                (id_penyewa, tanggal_sewa, tanggal_kembali, status)
                VALUES
                (:id_penyewa, :tanggal_sewa, :tanggal_kembali, :status)";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($data) {
        $sql = "UPDATE transaksi SET
                id_penyewa = :id_penyewa,
                tanggal_sewa = :tanggal_sewa,
                tanggal_kembali = :tanggal_kembali,
                status = :status
                WHERE id_transaksi = :id_transaksi";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    public function hapus($id) {
        $stmt = $this->pdo->prepare(
            "DELETE FROM transaksi WHERE id_transaksi = ?"
        );

        return $stmt->execute([$id]);
    }
}

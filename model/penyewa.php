<?php
class PenyewaModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT p.*,
                       COUNT(t.id_transaksi)          AS total_transaksi,
                       COALESCE(SUM(t.status = 'disewa'), 0) AS sedang_disewa
                FROM penyewa p
                LEFT JOIN transaksi_sewa t ON t.id_penyewa = p.id_penyewa
                GROUP BY p.id_penyewa
                ORDER BY p.nama";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM penyewa WHERE id_penyewa = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function tambah(array $d): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO penyewa (nama, no_telp, alamat, no_identitas)
             VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$d['nama'], $d['no_telp'], $d['alamat'], $d['no_identitas']]);
    }

    public function update(array $d): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE penyewa
                SET nama = ?, no_telp = ?, alamat = ?, no_identitas = ?
              WHERE id_penyewa = ?"
        );
        return $stmt->execute([
            $d['nama'], $d['no_telp'], $d['alamat'], $d['no_identitas'], $d['id_penyewa'],
        ]);
    }

    public function hapus($id): bool
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM penyewa WHERE id_penyewa = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Penyewa tidak bisa dihapus karena masih memiliki riwayat transaksi sewa.');
            }
            throw $e;
        }
    }
}

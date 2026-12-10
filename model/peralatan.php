<?php
class PeralatanModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function semua(string $kata = ''): array
    {
        if ($kata === '') {
            $stmt = $this->db->prepare("SELECT * FROM peralatan ORDER BY nama_alat");
            $stmt->execute();
        } else {
            $stmt = $this->db->prepare(
                "SELECT * FROM peralatan WHERE nama_alat LIKE :kata ORDER BY nama_alat"
            );
            $stmt->execute([':kata' => '%' . $kata . '%']);
        }
        return $stmt->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM peralatan WHERE id_alat = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    // PERBAIKAN: Ubah return type jadi int agar bisa dapat ID baru dari Controller
    public function tambah(array $d): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO peralatan (nama_alat, kategori, stok_total, stok_tersedia, harga_per_hari)
             VALUES (:nama, :kategori, :stok_total, :stok_tersedia, :harga)"
        );
        $stmt->execute([
            ':nama'          => $d['nama_alat'],
            ':kategori'      => $d['kategori'],
            ':stok_total'    => $d['stok_total'],
            ':stok_tersedia' => $d['stok_total'],
            ':harga'         => $d['harga_per_hari'],
        ]);
        
        return (int)$this->db->lastInsertId();
    }

    // PERBAIKAN: Tambahkan method updateGambar untuk menyimpan nama file ke database
    public function updateGambar(int $id, string $namaGambar): void
    {
        $stmt = $this->db->prepare("UPDATE peralatan SET gambar = ? WHERE id_alat = ?");
        $stmt->execute([$namaGambar, $id]);
    }

    public function ubah(int $id, array $d): bool
    {
        $lama = $this->cari($id);
        if ($lama === null) {
            throw new RuntimeException('Data alat tidak ditemukan.');
        }

        $tersedia = (int)$lama['stok_tersedia'] + ($d['stok_total'] - (int)$lama['stok_total']);
        if ($tersedia < 0) {
            throw new RuntimeException('Stok total tidak boleh lebih kecil dari jumlah alat yang sedang disewa.');
        }

        // PERBAIKAN: Tambahkan pengecekan jika ada gambar baru yang di-upload
        $sql = "UPDATE peralatan
                SET nama_alat = :nama, kategori = :kategori, stok_total = :stok_total,
                    stok_tersedia = :stok_tersedia, harga_per_hari = :harga";
        
        $params = [
            ':nama'          => $d['nama_alat'],
            ':kategori'      => $d['kategori'],
            ':stok_total'    => $d['stok_total'],
            ':stok_tersedia' => $tersedia,
            ':harga'         => $d['harga_per_hari'],
            ':id'            => $id,
        ];

        // Kalau ada gambar baru, tambahkan ke query dan parameter
        if (isset($d['gambar'])) {
            $sql .= ", gambar = :gambar";
            $params[':gambar'] = $d['gambar'];
        }

        $sql .= " WHERE id_alat = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function hapus(int $id): bool
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM peralatan WHERE id_alat = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new RuntimeException('Alat tidak bisa dihapus karena sudah dipakai di transaksi sewa.');
            }
            throw $e;
        }
    }
}
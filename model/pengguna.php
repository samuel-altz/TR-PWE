<?php

class PenggunaModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function semua(): array
    {
        $sql = "SELECT p.id_pengguna, p.username, p.nama, p.peran, p.aktif, p.dibuat_pada, p.terakhir_masuk,
                       COUNT(r.id_riwayat) AS jumlah_aktivitas,
                       MAX(r.waktu)        AS aktivitas_terakhir
                FROM pengguna p
                LEFT JOIN riwayat_aktivitas r ON r.id_pengguna = p.id_pengguna
                GROUP BY p.id_pengguna
                ORDER BY p.aktif DESC, p.peran = 'utama' DESC, p.nama";
        return $this->db->query($sql)->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id_pengguna, username, nama, peran, aktif, dibuat_pada, terakhir_masuk
             FROM pengguna WHERE id_pengguna = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function tambah(array $d): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO pengguna (username, nama, password_hash, peran) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$d['username'], $d['nama'], password_hash($d['password'], PASSWORD_DEFAULT), $d['peran']]);
        return (int)$this->db->lastInsertId();
    }

    public function ubah(int $id, array $d): void
    {
        $lama = $this->cari($id);
        if ($lama === null) {
            throw new RuntimeException('Akun admin tidak ditemukan.');
        }
        if ($lama['peran'] === 'utama' && $d['peran'] !== 'utama' && $this->sisaUtamaAktif($id) === 0) {
            throw new RuntimeException('Harus ada minimal satu admin utama yang aktif.');
        }

        if ($d['password'] !== '') {
            $stmt = $this->db->prepare("UPDATE pengguna SET nama = ?, peran = ?, password_hash = ? WHERE id_pengguna = ?");
            $stmt->execute([$d['nama'], $d['peran'], password_hash($d['password'], PASSWORD_DEFAULT), $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE pengguna SET nama = ?, peran = ? WHERE id_pengguna = ?");
            $stmt->execute([$d['nama'], $d['peran'], $id]);
        }
    }

    public function setAktif(int $id, bool $aktif): void
    {
        $akun = $this->cari($id);
        if ($akun === null) {
            throw new RuntimeException('Akun admin tidak ditemukan.');
        }
        if (!$aktif && $akun['peran'] === 'utama' && $this->sisaUtamaAktif($id) === 0) {
            throw new RuntimeException('Harus ada minimal satu admin utama yang aktif.');
        }
        $stmt = $this->db->prepare("UPDATE pengguna SET aktif = ? WHERE id_pengguna = ?");
        $stmt->execute([$aktif ? 1 : 0, $id]);
    }

    public function hapus(int $id): void
    {
        $akun = $this->cari($id);
        if ($akun === null) {
            throw new RuntimeException('Akun admin tidak ditemukan.');
        }
        if ($akun['peran'] === 'utama' && $this->sisaUtamaAktif($id) === 0) {
            throw new RuntimeException('Harus ada minimal satu admin utama yang aktif.');
        }
        
        $stmt = $this->db->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
        $stmt->execute([$id]);
    }

    public function catatMasuk(int $id): void
    {
        $this->db->prepare("UPDATE pengguna SET terakhir_masuk = NOW() WHERE id_pengguna = ?")->execute([$id]);
    }

    
    private function sisaUtamaAktif(int $kecuali): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM pengguna WHERE peran = 'utama' AND aktif = 1 AND id_pengguna <> ?"
        );
        $stmt->execute([$kecuali]);
        return (int)$stmt->fetchColumn();
    }
}

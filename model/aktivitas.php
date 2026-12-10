<?php

class AktivitasModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }


    public function catat(string $modul, string $aksi, string $keterangan, ?int $idTarget = null): void
    {
        $u = $_SESSION['pengguna'] ?? null;
        $this->simpan($u['id'] ?? null, $u['username'] ?? '(tidak diketahui)', $modul, $aksi, $keterangan, $idTarget);
    }


    public function catatSebagai(?int $idPengguna, string $username, string $modul, string $aksi, string $keterangan, ?int $idTarget = null): void
    {
        $this->simpan($idPengguna, $username, $modul, $aksi, $keterangan, $idTarget);
    }

    private function simpan(?int $idPengguna, string $username, string $modul, string $aksi, string $keterangan, ?int $idTarget): void
    {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO riwayat_aktivitas (id_pengguna, username, modul, aksi, keterangan, id_target, ip)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $idPengguna,
                mb_substr($username, 0, 50),
                $modul,
                $aksi,
                mb_substr($keterangan, 0, 500),
                $idTarget,
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]);
        } catch (Throwable $e) {
            error_log('Gagal mencatat riwayat: ' . $e->getMessage());
        }
    }

    public static function selisih(array $lama, array $baru, array $label, array $format = []): string
    {
        $bagian = [];
        foreach ($label as $kolom => $nama) {
            if (!array_key_exists($kolom, $baru)) continue;
            $a = (string)($lama[$kolom] ?? '');
            $b = (string)$baru[$kolom];
            if (self::normal($a) === self::normal($b)) continue;
            if (isset($format[$kolom])) {
                $a = $format[$kolom]($a);
                $b = $format[$kolom]($b);
            }
            $bagian[] = $nama . ': ' . ($a === '' ? '-' : $a) . ' → ' . ($b === '' ? '-' : $b);
        }
        return $bagian ? implode('; ', $bagian) : 'tanpa perubahan data';
    }

    private static function normal(string $s): string
    {
        return preg_match('/^-?\d+\.\d+$/', $s) ? rtrim(rtrim($s, '0'), '.') : $s;
    }

    public static function rupiah($angka): string
    {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }


    private function kondisi(array $f): array
    {
        $where = [];
        $param = [];

        if (!empty($f['pengguna'])) {
            $where[] = 'r.id_pengguna = ?';
            $param[] = (int)$f['pengguna'];
        }
        if (!empty($f['modul'])) {
            $where[] = 'r.modul = ?';
            $param[] = $f['modul'];
        }
        if (!empty($f['dari'])) {
            $where[] = 'r.waktu >= ?';
            $param[] = $f['dari'] . ' 00:00:00';
        }
        if (!empty($f['sampai'])) {
            $where[] = 'r.waktu <= ?';
            $param[] = $f['sampai'] . ' 23:59:59';
        }
        if (!empty($f['kata'])) {
            $where[] = '(r.keterangan LIKE ? OR r.username LIKE ?)';
            $param[] = '%' . $f['kata'] . '%';
            $param[] = '%' . $f['kata'] . '%';
        }

        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $param];
    }

    public function hitung(array $filter): int
    {
        [$where, $param] = $this->kondisi($filter);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM riwayat_aktivitas r $where");
        $stmt->execute($param);
        return (int)$stmt->fetchColumn();
    }

    public function cari(array $filter, int $batas, int $mulai): array
    {
        [$where, $param] = $this->kondisi($filter);
        $sql = "SELECT r.*, p.nama AS nama_pengguna
                FROM riwayat_aktivitas r
                LEFT JOIN pengguna p ON p.id_pengguna = r.id_pengguna
                $where
                ORDER BY r.id_riwayat DESC
                LIMIT " . (int)$batas . " OFFSET " . (int)$mulai;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($param);
        return $stmt->fetchAll();
    }
}

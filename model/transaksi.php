<?php
class TransaksiModel
{
    private PDO $pdo;

    const DENDA_PERSEN_PER_HARI = 50;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $sql = "SELECT t.*, p.nama AS nama_penyewa, a.nama_alat, a.harga_per_hari
                FROM transaksi_sewa t
                JOIN penyewa   p ON t.id_penyewa = p.id_penyewa
                JOIN peralatan a ON t.id_alat    = a.id_alat
                ORDER BY t.id_transaksi DESC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            "SELECT t.*, a.nama_alat, a.harga_per_hari
             FROM transaksi_sewa t
             JOIN peralatan a ON t.id_alat = a.id_alat
             WHERE t.id_transaksi = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function idTerakhir(): int
    {
        return (int)$this->pdo->lastInsertId();
    }

    public function ringkas($id): string
    {
        $stmt = $this->pdo->prepare(
            "SELECT t.jumlah, a.nama_alat, p.nama
             FROM transaksi_sewa t
             JOIN peralatan a ON a.id_alat = t.id_alat
             JOIN penyewa   p ON p.id_penyewa = t.id_penyewa
             WHERE t.id_transaksi = ?"
        );
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        return $r ? '#' . $id . ' ' . $r['nama_alat'] . ' x' . $r['jumlah'] . ' oleh ' . $r['nama'] : '#' . $id;
    }
    public function getStruk($id)
    {
    $stmt = $this->pdo->prepare(
        "SELECT t.*, p.nama AS nama_penyewa, p.no_telp, p.alamat,
                a.nama_alat, a.harga_per_hari
         FROM transaksi_sewa t
         JOIN penyewa   p ON t.id_penyewa = p.id_penyewa
         JOIN peralatan a ON t.id_alat    = a.id_alat
         WHERE t.id_transaksi = ?"
    );
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if (!$r) {
        return null;
    }
    $r['hari']        = $this->hitungHari($r['tgl_sewa'], $r['tgl_kembali_rencana']);
    $r['total_bayar'] = (float)$r['total_biaya'] + (float)$r['denda'];
    return $r;
    }
    public function getPenyewa(): array
    {
        return $this->pdo->query(
            "SELECT id_penyewa, nama FROM penyewa ORDER BY nama"
        )->fetchAll();
    }

    public function getAlatTersedia(): array
    {
        return $this->pdo->query(
            "SELECT id_alat, nama_alat, stok_tersedia, harga_per_hari
             FROM peralatan WHERE stok_tersedia > 0 ORDER BY nama_alat"
        )->fetchAll();
    }


    private function hitungHari(string $mulai, string $selesai): int
    {
        $hari = (new DateTime($mulai))->diff(new DateTime($selesai))->days;
        return max(1, $hari); 
    }


    public function tambah(array $d): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT harga_per_hari, stok_tersedia
                 FROM peralatan WHERE id_alat = ? FOR UPDATE"
            );
            $stmt->execute([$d['id_alat']]);
            $alat = $stmt->fetch();

            if (!$alat) {
                throw new RuntimeException('Peralatan tidak ditemukan.');
            }
            if ($alat['stok_tersedia'] < $d['jumlah']) {
                throw new RuntimeException(
                    'Stok tidak cukup. Tersedia: ' . $alat['stok_tersedia']
                );
            }

            $hari  = $this->hitungHari($d['tgl_sewa'], $d['tgl_kembali_rencana']);
            $total = $hari * $alat['harga_per_hari'] * $d['jumlah'];

            $ins = $this->pdo->prepare(
                "INSERT INTO transaksi_sewa
                 (id_alat, id_penyewa, jumlah, tgl_sewa, tgl_kembali_rencana,
                  total_biaya, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'disewa')"
            );
            $ins->execute([
                $d['id_alat'], $d['id_penyewa'], $d['jumlah'],
                $d['tgl_sewa'], $d['tgl_kembali_rencana'], $total,
            ]);

            $upd = $this->pdo->prepare(
                "UPDATE peralatan SET stok_tersedia = stok_tersedia - ?
                 WHERE id_alat = ?"
            );
            $upd->execute([$d['jumlah'], $d['id_alat']]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update(array $d): bool
    {
        $trx = $this->getById($d['id_transaksi']);
        if (!$trx) {
            throw new RuntimeException('Transaksi tidak ditemukan.');
        }
        if ($trx['status'] !== 'disewa') {
            throw new RuntimeException('Transaksi yang sudah dikembalikan tidak bisa diedit.');
        }

        $stmt = $this->pdo->prepare(
            "SELECT harga_per_hari FROM peralatan WHERE id_alat = ?"
        );
        $stmt->execute([$trx['id_alat']]);
        $harga = $stmt->fetchColumn();

        $hari  = $this->hitungHari($d['tgl_sewa'], $d['tgl_kembali_rencana']);
        $total = $hari * $harga * $trx['jumlah'];

        $upd = $this->pdo->prepare(
            "UPDATE transaksi_sewa SET
                id_penyewa = ?, tgl_sewa = ?, tgl_kembali_rencana = ?, total_biaya = ?
             WHERE id_transaksi = ?"
        );
        return $upd->execute([
            $d['id_penyewa'], $d['tgl_sewa'], $d['tgl_kembali_rencana'],
            $total, $d['id_transaksi'],
        ]);
    }

    
    public function kembalikan($id, string $tglAktual): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT t.*, a.harga_per_hari
                 FROM transaksi_sewa t
                 JOIN peralatan a ON t.id_alat = a.id_alat
                 WHERE t.id_transaksi = ? FOR UPDATE"
            );
            $stmt->execute([$id]);
            $trx = $stmt->fetch();

            if (!$trx) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }
            if ($trx['status'] !== 'disewa') {
                throw new RuntimeException('Transaksi ini sudah dikembalikan.');
            }

            $denda = 0;
            if ($tglAktual > $trx['tgl_kembali_rencana']) {
                $telat = (new DateTime($trx['tgl_kembali_rencana']))
                            ->diff(new DateTime($tglAktual))->days;
                $denda = $telat * $trx['harga_per_hari'] * $trx['jumlah']
                         * (self::DENDA_PERSEN_PER_HARI / 100);
            }

            $upd = $this->pdo->prepare(
                "UPDATE transaksi_sewa SET
                    tgl_kembali_aktual = ?, denda = ?, status = 'dikembalikan'
                 WHERE id_transaksi = ?"
            );
            $upd->execute([$tglAktual, $denda, $id]);

            $stok = $this->pdo->prepare(
                "UPDATE peralatan SET stok_tersedia = stok_tersedia + ?
                 WHERE id_alat = ?"
            );
            $stok->execute([$trx['jumlah'], $trx['id_alat']]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function hapus($id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM transaksi_sewa WHERE id_transaksi = ? FOR UPDATE"
            );
            $stmt->execute([$id]);
            $trx = $stmt->fetch();

            if (!$trx) {
                throw new RuntimeException('Transaksi tidak ditemukan.');
            }

            if ($trx['status'] === 'disewa') {
                $stok = $this->pdo->prepare(
                    "UPDATE peralatan SET stok_tersedia = stok_tersedia + ?
                     WHERE id_alat = ?"
                );
                $stok->execute([$trx['jumlah'], $trx['id_alat']]);
            }

            $del = $this->pdo->prepare(
                "DELETE FROM transaksi_sewa WHERE id_transaksi = ?"
            );
            $del->execute([$id]);

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}

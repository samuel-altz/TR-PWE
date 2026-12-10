<?php
require_once __DIR__ . '/../model/transaksi.php';
require_once __DIR__ . '/../model/aktivitas.php';
class TransaksiController
{
    private TransaksiModel $model;
    private AktivitasModel $log;

    public function __construct(PDO $db)
    {
        $this->model = new TransaksiModel($db);
        $this->log   = new AktivitasModel($db);
    }

    public function index(): void
    {
        $this->tampil(null);
    }
    public function ubah(): void
    {
        $dataEdit = $this->model->getById((int)($_GET['id'] ?? 0)) ?: null;

        if ($dataEdit === null) {
            $this->kembali('error', 'Data transaksi tidak ditemukan.');
        }
        if ($dataEdit['status'] !== 'disewa') {
            $this->kembali('error', 'Transaksi yang sudah dikembalikan tidak bisa diubah.');
        }

        $this->tampil($dataEdit);
    }

    public function simpan(): void
    {
        $this->hanyaPost();

        [$data, $error] = $this->validasi($_POST, true);
        if ($error !== null) {
            $this->kembali('error', $error);
        }

        $this->jalankan(function () use ($data) {
            $this->model->tambah($data);
            $id = $this->model->idTerakhir();
            $this->log->catat('transaksi', 'tambah',
                'Mencatat sewa ' . $this->model->ringkas($id) . ' (' . $data['tgl_sewa'] . ' s/d ' . $data['tgl_kembali_rencana'] . ')', $id);
        }, 'Transaksi berhasil ditambahkan.');
    }

    public function update(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_transaksi'] ?? 0);
        [$data, $error] = $this->validasi($_POST, false);
        if ($error !== null) {
            $this->kembali('error', $error, 'ubah', $id);
        }

        $data['id_transaksi'] = $id;
        $this->jalankan(function () use ($data, $id) {
            $lama = $this->model->getById($id) ?: [];
            $this->model->update($data);
            $this->log->catat('transaksi', 'ubah',
                'Mengubah sewa ' . $this->model->ringkas($id) . ': ' . AktivitasModel::selisih($lama, $data, [
                    'id_penyewa'          => 'ID penyewa',
                    'tgl_sewa'            => 'Tgl sewa',
                    'tgl_kembali_rencana' => 'Tgl kembali',
                ]), $id);
        }, 'Transaksi berhasil diubah.', 'ubah', $id);
    }

    public function kembalikan(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_transaksi'] ?? 0);
        $this->jalankan(function () use ($id) {
            $this->model->kembalikan($id, date('Y-m-d'));
            $t     = $this->model->getById($id);
            $denda = (float)($t['denda'] ?? 0);
            $this->log->catat('transaksi', 'kembalikan',
                'Menerima pengembalian sewa ' . $this->model->ringkas($id)
                . ($denda > 0 ? ', denda ' . AktivitasModel::rupiah($denda) : ', tanpa denda'), $id);
        }, 'Pengembalian berhasil dicatat. Stok alat sudah dikembalikan.');
    }

    public function proseshapus(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_transaksi'] ?? 0);
        $this->jalankan(function () use ($id) {
            $ringkas = $this->model->ringkas($id);   // ambil dulu, setelah dihapus datanya sudah tidak ada
            $this->model->hapus($id);
            $this->log->catat('transaksi', 'hapus', 'Menghapus sewa ' . $ringkas, $id);
        }, 'Transaksi berhasil dihapus.');
    }
    public function struk(): void
    {
    $t = $this->model->getStruk((int)($_GET['id'] ?? 0));
    if ($t === null) {
        $this->kembali('error', 'Data transaksi tidak ditemukan.');
    }
    $kasir = $_SESSION['pengguna']['nama'] ?? '-';

    require __DIR__ . '/../view/transaksi/struk.php';
    }
    private function tampil(?array $dataEdit): void
    {
        $daftarTransaksi = $this->model->getAll();
        $daftarPenyewa   = $this->model->getPenyewa();
        $daftarAlat      = $this->model->getAlatTersedia();
        $pesan           = $this->ambilPesan();

        require __DIR__ . '/../view/transaksi/dashboard.php';
    }
    private function jalankan(callable $proses, string $pesanSukses, string $aksiGagal = 'index', ?int $id = null): void
    {
        try {
            $proses();
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), $aksiGagal, $id);
        } catch (PDOException $e) {
            $this->kembali('error', 'Terjadi kesalahan pada database.', $aksiGagal, $id);
        }

        $this->kembali('sukses', $pesanSukses);
    }

    private function validasi(array $in, bool $tambah): array
    {
        $idPenyewa = filter_var($in['id_penyewa'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $sewa      = trim($in['tgl_sewa'] ?? '');
        $kembali   = trim($in['tgl_kembali_rencana'] ?? '');

        if ($idPenyewa === false) {
            return [null, 'Penyewa wajib dipilih.'];
        }
        if (!$this->tanggalValid($sewa) || !$this->tanggalValid($kembali)) {
            return [null, 'Tanggal sewa dan tanggal kembali wajib diisi dengan benar.'];
        }
        if ($kembali < $sewa) {
            return [null, 'Tanggal kembali tidak boleh sebelum tanggal sewa.'];
        }

        $data = [
            'id_penyewa'          => $idPenyewa,
            'tgl_sewa'            => $sewa,
            'tgl_kembali_rencana' => $kembali,
        ];

        if ($tambah) {
            $idAlat = filter_var($in['id_alat'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $jumlah = filter_var($in['jumlah'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if ($idAlat === false) {
                return [null, 'Peralatan wajib dipilih.'];
            }
            if ($jumlah === false) {
                return [null, 'Jumlah harus berupa angka bulat minimal 1.'];
            }

            $data['id_alat'] = $idAlat;
            $data['jumlah']  = $jumlah;
        }

        return [$data, null];
    }

    private function tanggalValid(string $tgl): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $tgl);
        return $d !== false && $d->format('Y-m-d') === $tgl;
    }

    private function ambilPesan(): ?array
    {
        $pesan = $_SESSION['pesan'] ?? null;
        unset($_SESSION['pesan']);
        return $pesan;
    }

    private function kembali(string $tipe, string $isi, string $aksi = 'index', ?int $id = null): void
    {
        $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $isi];

        $url = 'index.php?page=transaksi&aksi=' . $aksi;
        if ($id !== null && $id > 0) {
            $url .= '&id=' . $id;
        }

        header('Location: ' . $url);
        exit;
    }

    private function hanyaPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali('error', 'Permintaan tidak valid.');
        }
    }
}

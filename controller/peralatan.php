<?php

require_once __DIR__ . '/../model/peralatan.php';

class PeralatanController
{
    private PeralatanModel $model;

    public function __construct(PDO $db)
    {
        $this->model = new PeralatanModel($db);
    }

    public function index(): void
    {
        $daftarAlat = $this->model->semua();
        $pesan = $this->ambilPesan();
        require __DIR__ . '/../view/peralatan/lihat.php';
    }

    public function tambah(): void
    {
        $pesan = $this->ambilPesan();
        require __DIR__ . '/../view/peralatan/tambah.php';
    }

    public function ubah(): void
    {
        $kata = trim($_GET['cari'] ?? '');

        $alatEdit = null;
        if (isset($_GET['id'])) {
            $alatEdit = $this->model->cari((int)$_GET['id']);
            if ($alatEdit === null) {
                $this->kembali('error', 'Data alat tidak ditemukan.', 'ubah');
            }
        }

        $daftarAlat = $this->model->semua($kata);
        $pesan = $this->ambilPesan();
        require __DIR__ . '/../view/peralatan/ubah.php';
    }

    public function hapus(): void
    {
        $kata = trim($_GET['cari'] ?? '');
        $daftarAlat = $this->model->semua($kata);
        $pesan = $this->ambilPesan();
        require __DIR__ . '/../view/peralatan/hapus.php';
    }

    public function simpan(): void
    {
        $this->hanyaPost();

        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'tambah');
        }

        $this->model->tambah($data);
        $this->kembali('sukses', 'Alat berhasil ditambahkan.', 'index');
    }

    public function update(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_alat'] ?? 0);
        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'ubah');
        }

        try {
            $this->model->ubah($id, $data);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'ubah');
        }
        $this->kembali('sukses', 'Data alat berhasil diubah.', 'ubah');
    }

    public function proseshapus(): void
    {
        $this->hanyaPost();

        try {
            $this->model->hapus((int)($_POST['id_alat'] ?? 0));
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'hapus');
        }
        $this->kembali('sukses', 'Alat berhasil dihapus.', 'hapus');
    }

    private function ambilPesan(): ?array
    {
        $pesan = $_SESSION['pesan'] ?? null;
        unset($_SESSION['pesan']);   
        return $pesan;
    }

    private function validasi(array $in): array
    {
        $nama     = trim($in['nama_alat'] ?? '');
        $kategori = trim($in['kategori'] ?? '');
        $stok     = filter_var($in['stok_total'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $harga    = filter_var($in['harga_per_hari'] ?? '', FILTER_VALIDATE_FLOAT);

        if ($nama === '' || mb_strlen($nama) > 100) {
            return [null, 'Nama alat wajib diisi (maksimal 100 karakter).'];
        }
        if ($kategori === '' || mb_strlen($kategori) > 50) {
            return [null, 'Kategori wajib diisi (maksimal 50 karakter).'];
        }
        if ($stok === false) {
            return [null, 'Stok total harus berupa angka bulat 0 atau lebih.'];
        }
        if ($harga === false || $harga < 0) {
            return [null, 'Harga sewa per hari harus berupa angka 0 atau lebih.'];
        }

        return [[
            'nama_alat'      => $nama,
            'kategori'       => $kategori,
            'stok_total'     => $stok,
            'harga_per_hari' => $harga,
        ], null];
    }

    private function kembali(string $tipe, string $isi, string $aksi = 'index'): void
    {
        $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $isi];
        header('Location: index.php?page=peralatan&aksi=' . $aksi);
        exit;
    }

    private function hanyaPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->kembali('error', 'Permintaan tidak valid.');
        }
    }
}
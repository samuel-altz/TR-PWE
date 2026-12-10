<?php

require_once __DIR__ . '/../model/peralatan.php';
require_once __DIR__ . '/../model/aktivitas.php';

class PeralatanController
{
    private PeralatanModel $model;
    private AktivitasModel $log;

    public function __construct(PDO $db)
    {
        $this->model = new PeralatanModel($db);
        $this->log   = new AktivitasModel($db);
    }

    public function index(): void
    {
        $daftarAlat = $this->model->semua();
        $pesan = $this->ambilPesan();
        
        require __DIR__ . '/../view/peralatan/dashboard.php'; 
    }

    public function simpan(): void
    {
        $this->hanyaPost();

        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'index');
        }

        try {
            $idBaru = $this->model->tambah($data);
            
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $namaGambar = $this->uploadGambar($_FILES['gambar'], $idBaru);
                if ($namaGambar) {
                    $this->model->updateGambar($idBaru, $namaGambar);
                }
            }

            $this->log->catat('peralatan', 'tambah',
                'Menambah alat "' . $data['nama_alat'] . '" (' . $data['kategori'] . ', stok ' . $data['stok_total']
                . ', ' . AktivitasModel::rupiah($data['harga_per_hari']) . '/hari)');
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'index');
        }

        $this->kembali('sukses', 'Alat berhasil ditambahkan.', 'index');
    }

    public function update(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_alat'] ?? 0);
        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'index');
        }

        $lama = $this->model->cari($id);
        try {
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                $namaGambar = $this->uploadGambar($_FILES['gambar'], $id);
                if ($namaGambar) {
                    $data['gambar'] = $namaGambar;
                }
            }

            $this->model->ubah($id, $data);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'index');
        }

        $this->log->catat('peralatan', 'ubah',
            'Mengubah alat "' . ($lama['nama_alat'] ?? '#' . $id) . '": ' . AktivitasModel::selisih($lama ?? [], $data, [
                'nama_alat'      => 'Nama',
                'kategori'       => 'Kategori',
                'stok_total'     => 'Stok total',
                'harga_per_hari' => 'Harga/hari',
            ], ['harga_per_hari' => fn($v) => AktivitasModel::rupiah($v)]), $id);
        
        $this->kembali('sukses', 'Data alat berhasil diubah.', 'index');
    }

    public function proseshapus(): void
    {
        $this->hanyaPost();

        $id   = (int)($_POST['id_alat'] ?? 0);
        $lama = $this->model->cari($id);
        try {
            $this->model->hapus($id);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'index');
        }
        $this->log->catat('peralatan', 'hapus', 'Menghapus alat "' . ($lama['nama_alat'] ?? '#' . $id) . '"', $id);
        $this->kembali('sukses', 'Alat berhasil dihapus.', 'index');
    }

    private function uploadGambar(array $file, int $id): ?string
    {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $folderTujuan = __DIR__ . '/../ui/foto/';
        
        if (!is_dir($folderTujuan)) {
            mkdir($folderTujuan, 0777, true);
        }

        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $diizinkan = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $diizinkan)) {
            throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
        }

        // Paksa nama file menjadi ID + ekstensi (contoh: 11.jpg)
        $namaBaru = $id . '.' . $ekstensi;
        $pathLengkap = $folderTujuan . $namaBaru;

        // Hapus file lama jika ekstensinya berbeda (misal sebelumnya .png, sekarang upload .jpg)
        $fileLama = glob($folderTujuan . $id . '.*');
        if ($fileLama) {
            foreach ($fileLama as $file) {
                unlink($file); 
            }
        }

        if (!move_uploaded_file($file['tmp_name'], $pathLengkap)) {
            throw new RuntimeException('Gagal mengunggah gambar.');
        }

        return $namaBaru;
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
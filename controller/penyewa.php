<?php
require_once __DIR__ . '/../model/penyewa.php';
require_once __DIR__ . '/../model/aktivitas.php';

class PenyewaController
{
    private PenyewaModel $model;
    private AktivitasModel $log;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db    = $db;
        $this->model = new PenyewaModel($db);
        $this->log   = new AktivitasModel($db);
    }

    public function index(): void
    {
        $this->tampil(null);
    }

    public function ubah(): void
    {
        $dataEdit = $this->model->getById((int)($_GET['id'] ?? 0));

        if ($dataEdit === null) {
            $this->kembali('error', 'Data penyewa tidak ditemukan.');
        }

        $this->tampil($dataEdit);
    }

    public function simpan(): void
    {
        $this->hanyaPost();

        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'index', null, $_POST);
        }

        try {
            $this->model->tambah($data);
        } catch (PDOException $e) {
            $this->kembali('error', $this->pesanDatabase($e), 'index', null, $_POST);
        }
        $this->log->catat('penyewa', 'tambah', 'Menambah penyewa "' . $data['nama'] . '"', (int)$this->db->lastInsertId());
        $this->kembali('sukses', 'Penyewa berhasil ditambahkan.');
    }

    public function update(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_penyewa'] ?? 0);
        [$data, $error] = $this->validasi($_POST);
        if ($error !== null) {
            $this->kembali('error', $error, 'ubah', $id, $_POST);
        }

        $data['id_penyewa'] = $id;
        $lama = $this->model->getById($id) ?? [];
        try {
            $this->model->update($data);
        } catch (PDOException $e) {
            $this->kembali('error', $this->pesanDatabase($e), 'ubah', $id, $_POST);
        }
        $this->log->catat('penyewa', 'ubah',
            'Mengubah penyewa "' . ($lama['nama'] ?? '#' . $id) . '": ' . AktivitasModel::selisih($lama, $data, [
                'nama'         => 'Nama',
                'no_telp'      => 'Telepon',
                'alamat'       => 'Alamat',
                'no_identitas' => 'NIK',
            ]), $id);
        $this->kembali('sukses', 'Data penyewa berhasil diubah.');
    }

    public function proseshapus(): void
    {
        $this->hanyaPost();

        $id   = (int)($_POST['id_penyewa'] ?? 0);
        $lama = $this->model->getById($id);
        try {
            $this->model->hapus($id);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage());
        }
        $this->log->catat('penyewa', 'hapus', 'Menghapus penyewa "' . ($lama['nama'] ?? '#' . $id) . '"', $id);
        $this->kembali('sukses', 'Penyewa berhasil dihapus.');
    }

    private function tampil(?array $dataEdit): void
    {
        $daftarPenyewa = $this->model->getAll();
        $pesan         = $this->ambilPesan();
        $inputLama     = $this->ambilInputLama();

        require __DIR__ . '/../view/penyewa/dashboard.php';
    }

    private function validasi(array $in): array
    {
        $nama   = trim($in['nama'] ?? '');
        $telp   = trim($in['no_telp'] ?? '');
        $alamat = trim($in['alamat'] ?? '');
        $ident  = trim($in['no_identitas'] ?? '');

        if ($nama === '' || mb_strlen($nama) > 100) {
            return [null, 'Nama wajib diisi (maksimal 100 karakter).'];
        }
        if (!preg_match('/^[0-9+\-\s()]{8,20}$/', $telp)) {
            return [null, 'No. telepon harus 8-20 karakter, hanya angka, spasi, +, - atau tanda kurung.'];
        }
        if ($alamat === '' || mb_strlen($alamat) > 255) {
            return [null, 'Alamat wajib diisi (maksimal 255 karakter).'];
        }
        if (!preg_match('/^[0-9A-Za-z]{5,20}$/', $ident)) {
            return [null, 'No. identitas (NIK) harus 5-20 karakter huruf atau angka, tanpa spasi.'];
        }

        return [[
            'nama'         => $nama,
            'no_telp'      => $telp,
            'alamat'       => $alamat,
            'no_identitas' => $ident,
        ], null];
    }

    private function pesanDatabase(PDOException $e): string
    {
        if ($e->getCode() === '23000') {
            return 'No. identitas (NIK) ini sudah terdaftar atas penyewa lain.';
        }
        return 'Terjadi kesalahan pada database.';
    }

    private function ambilPesan(): ?array
    {
        $pesan = $_SESSION['pesan'] ?? null;
        unset($_SESSION['pesan']);
        return $pesan;
    }

    // Isian form yang gagal disimpan, supaya pengguna tidak mengetik ulang
    private function ambilInputLama(): ?array
    {
        $input = $_SESSION['input_lama_penyewa'] ?? null;
        unset($_SESSION['input_lama_penyewa']);
        return $input;
    }

    private function kembali(string $tipe, string $isi, string $aksi = 'index', ?int $id = null, ?array $input = null): void
    {
        $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $isi];
        if ($input !== null) {
            $_SESSION['input_lama_penyewa'] = [
                'nama'         => (string)($input['nama'] ?? ''),
                'no_telp'      => (string)($input['no_telp'] ?? ''),
                'alamat'       => (string)($input['alamat'] ?? ''),
                'no_identitas' => (string)($input['no_identitas'] ?? ''),
            ];
        }

        $url = 'index.php?page=penyewa&aksi=' . $aksi;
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

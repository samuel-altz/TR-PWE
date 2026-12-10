<?php
require_once __DIR__ . '/../model/pengguna.php';
require_once __DIR__ . '/../model/aktivitas.php';

class AdminController
{
    private PenggunaModel $model;
    private AktivitasModel $log;

    public function __construct(PDO $db)
    {
        $this->model = new PenggunaModel($db);
        $this->log   = new AktivitasModel($db);
    }

    public function index(): void
    {
        $this->tampil(null);
    }

    public function ubah(): void
    {
        $dataEdit = $this->model->cari((int)($_GET['id'] ?? 0));
        if ($dataEdit === null) {
            $this->kembali('error', 'Akun admin tidak ditemukan.');
        }
        $this->tampil($dataEdit);
    }

    public function simpan(): void
    {
        $this->hanyaPost();

        [$data, $error] = $this->validasi($_POST, true);
        if ($error !== null) {
            $this->kembali('error', $error, 'index', null, $_POST);
        }

        try {
            $id = $this->model->tambah($data);
        } catch (PDOException $e) {
            $this->kembali('error', $e->getCode() === '23000'
                ? 'Username "' . $data['username'] . '" sudah dipakai admin lain.'
                : 'Terjadi kesalahan pada database.', 'index', null, $_POST);
        }

        $this->log->catat('admin', 'tambah',
            'Menambah admin "' . $data['username'] . '" (' . $data['nama'] . ') sebagai ' . $this->namaPeran($data['peran']), $id);
        $this->kembali('sukses', 'Admin berhasil ditambahkan.');
    }

    public function update(): void
    {
        $this->hanyaPost();

        $id   = (int)($_POST['id_pengguna'] ?? 0);
        $lama = $this->model->cari($id);
        if ($lama === null) {
            $this->kembali('error', 'Akun admin tidak ditemukan.');
        }

        [$data, $error] = $this->validasi($_POST, false);
        if ($error !== null) {
            $this->kembali('error', $error, 'ubah', $id);
        }


        if ($id === $this->idSaya()) {
            $data['peran'] = $lama['peran'];
        }

        try {
            $this->model->ubah($id, $data);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage(), 'ubah', $id);
        }

        $perubahan = AktivitasModel::selisih($lama, $data, [
            'nama'  => 'Nama',
            'peran' => 'Peran',
        ], ['peran' => fn($v) => $this->namaPeran($v)]);
        if ($data['password'] !== '') {
            $perubahan = ($perubahan === 'tanpa perubahan data' ? '' : $perubahan . '; ') . 'password direset';
        }
        $this->log->catat('admin', 'ubah', 'Mengubah admin "' . $lama['username'] . '": ' . $perubahan, $id);

        if ($id === $this->idSaya()) {
            $_SESSION['pengguna']['nama'] = $data['nama'];
        }
        $this->kembali('sukses', 'Data admin berhasil diubah.');
    }

    public function ubahstatus(): void
    {
        $this->hanyaPost();

        $id    = (int)($_POST['id_pengguna'] ?? 0);
        $aktif = ($_POST['aktif'] ?? '') === '1';

        if ($id === $this->idSaya()) {
            $this->kembali('error', 'Akun yang sedang kamu pakai tidak bisa dinonaktifkan.');
        }

        $akun = $this->model->cari($id);
        try {
            $this->model->setAktif($id, $aktif);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage());
        }

        $this->log->catat('admin', $aktif ? 'aktifkan' : 'nonaktifkan',
            ($aktif ? 'Mengaktifkan' : 'Menonaktifkan') . ' admin "' . $akun['username'] . '"', $id);
        $this->kembali('sukses', $aktif ? 'Admin diaktifkan kembali.' : 'Admin dinonaktifkan. Dia tidak bisa masuk lagi.');
    }

    public function proseshapus(): void
    {
        $this->hanyaPost();

        $id = (int)($_POST['id_pengguna'] ?? 0);
        if ($id === $this->idSaya()) {
            $this->kembali('error', 'Akun yang sedang kamu pakai tidak bisa dihapus.');
        }

        $akun = $this->model->cari($id);
        try {
            $this->model->hapus($id);
        } catch (RuntimeException $e) {
            $this->kembali('error', $e->getMessage());
        }

        $this->log->catat('admin', 'hapus', 'Menghapus admin "' . $akun['username'] . '" (' . $akun['nama'] . ')', $id);
        $this->kembali('sukses', 'Admin dihapus. Riwayat aktivitasnya tetap tersimpan.');
    }

    private function tampil(?array $dataEdit): void
    {
        $daftarAdmin = $this->model->semua();
        $idSaya      = $this->idSaya();
        $pesan       = $this->ambilPesan();
        $inputLama   = $this->ambilInputLama();

        require __DIR__ . '/../view/admin/dashboard.php';
    }

    private function validasi(array $in, bool $tambah): array
    {
        $username = trim($in['username'] ?? '');
        $nama     = trim($in['nama'] ?? '');
        $password = (string)($in['password'] ?? '');
        $peran    = $in['peran'] ?? 'admin';

        if ($tambah && !preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) {
            return [null, 'Username harus 3-50 karakter: huruf, angka, titik, atau garis bawah.'];
        }
        if ($nama === '' || mb_strlen($nama) > 100) {
            return [null, 'Nama wajib diisi (maksimal 100 karakter).'];
        }
        if (!in_array($peran, ['utama', 'admin'], true)) {
            return [null, 'Peran tidak valid.'];
        }
        if ($tambah || $password !== '') {
            if (mb_strlen($password) < 8) {
                return [null, 'Password minimal 8 karakter.'];
            }
            if (strlen($password) > 72) {
                return [null, 'Password maksimal 72 karakter.'];
            }
        }

        return [[
            'username' => $username,
            'nama'     => $nama,
            'peran'    => $peran,
            'password' => $password,
        ], null];
    }

    private function namaPeran(string $peran): string
    {
        return $peran === 'utama' ? 'Admin utama' : 'Admin';
    }

    private function idSaya(): int
    {
        return (int)($_SESSION['pengguna']['id'] ?? 0);
    }

    private function ambilPesan(): ?array
    {
        $pesan = $_SESSION['pesan'] ?? null;
        unset($_SESSION['pesan']);
        return $pesan;
    }

    // Isian form tambah yang gagal disimpan (password sengaja tidak ikut disimpan)
    private function ambilInputLama(): ?array
    {
        $input = $_SESSION['input_lama_admin'] ?? null;
        unset($_SESSION['input_lama_admin']);
        return $input;
    }

    private function kembali(string $tipe, string $isi, string $aksi = 'index', ?int $id = null, ?array $input = null): void
    {
        $_SESSION['pesan'] = ['tipe' => $tipe, 'isi' => $isi];
        if ($input !== null) {
            $_SESSION['input_lama_admin'] = [
                'username' => (string)($input['username'] ?? ''),
                'nama'     => (string)($input['nama'] ?? ''),
                'peran'    => (string)($input['peran'] ?? 'admin'),
            ];
        }

        $url = 'index.php?page=admin&aksi=' . $aksi;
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

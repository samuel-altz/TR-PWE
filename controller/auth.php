<?php
require_once __DIR__ . '/../model/aktivitas.php';
require_once __DIR__ . '/../model/pengguna.php';

class AuthController
{
    private PDO $db;
    private AktivitasModel $log;

    public function __construct(PDO $db)
    {
        $this->db  = $db;
        $this->log = new AktivitasModel($db);
    }


    public function index(): void
    {
        if (!empty($_SESSION['pengguna'])) {
            header('Location: index.php');
            exit;
        }

        $error = $_SESSION['error_login'] ?? null;
        $usernameLama = $_SESSION['username_lama'] ?? '';
        unset($_SESSION['error_login'], $_SESSION['username_lama']);

        $pesan = $error !== null ? ['tipe' => 'error', 'isi' => $error] : null;
        require __DIR__ . '/../view/auth/login.php';
    }


    public function masuk(): void
    {
        $this->hanyaPost();

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $this->db->prepare("SELECT * FROM pengguna WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->log->catatSebagai($user ? (int)$user['id_pengguna'] : null, $username !== '' ? $username : '(kosong)',
                'auth', 'gagal_masuk', 'Percobaan masuk gagal (password atau username salah)');
            $_SESSION['error_login']   = 'Username atau password salah.';
            $_SESSION['username_lama'] = $username;
            header('Location: index.php?page=auth');
            exit;
        }


        if (!(int)$user['aktif']) {
            $this->log->catatSebagai((int)$user['id_pengguna'], $user['username'],
                'auth', 'gagal_masuk', 'Percobaan masuk ditolak: akun dinonaktifkan');
            $_SESSION['error_login']   = 'Akun ini sudah dinonaktifkan. Hubungi admin utama.';
            $_SESSION['username_lama'] = $username;
            header('Location: index.php?page=auth');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['pengguna'] = [
            'id'       => (int)$user['id_pengguna'],
            'username' => $user['username'],
            'nama'     => $user['nama'],
            'peran'    => $user['peran'],
        ];

        (new PenggunaModel($this->db))->catatMasuk((int)$user['id_pengguna']);
        $this->log->catat('auth', 'masuk', 'Masuk ke aplikasi');

        header('Location: index.php');
        exit;
    }

    public function keluar(): void
    {
        $this->hanyaPost();

        if (!empty($_SESSION['pengguna'])) {
            $this->log->catat('auth', 'keluar', 'Keluar dari aplikasi');
        }

        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=katalog');
        exit;
    }

    private function hanyaPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=auth');
            exit;
        }
    }
}
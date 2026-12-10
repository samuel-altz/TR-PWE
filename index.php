<?php
session_start();

require_once __DIR__ . '/koneksi/koneksi.php';

$halaman = [
    'peralatan' => ['controller/peralatan.php', 'PeralatanController'],
    'penyewa'   => ['controller/penyewa.php',   'PenyewaController'],
    'transaksi' => ['controller/transaksi.php', 'TransaksiController'],
    'admin'     => ['controller/admin.php',     'AdminController'],
    'riwayat'   => ['controller/riwayat.php',   'RiwayatController'],
    'auth'      => ['controller/auth.php',      'AuthController'],
];

$halamanUtama = ['admin', 'riwayat'];
$page = $_GET['page'] ?? (empty($_SESSION['pengguna']) ? 'katalog' : 'beranda');
$halamanPublik = ['auth', 'katalog'];
$aksi = $_GET['aksi'] ?? 'index';

if (!in_array($page, $halamanPublik, true) && empty($_SESSION['pengguna'])) {
    header('Location: index.php?page=auth');
    exit;
}

if (!in_array($page, $halamanPublik, true)) {
    $stmt = getKoneksi()->prepare("SELECT username, nama, peran, aktif FROM pengguna WHERE id_pengguna = ?");
    $stmt->execute([(int)$_SESSION['pengguna']['id']]);
    $akun = $stmt->fetch();

    if (!$akun || !(int)$akun['aktif']) {
        $_SESSION = [];
        $_SESSION['error_login'] = 'Sesi berakhir: akun ini sudah dinonaktifkan atau dihapus.';
        header('Location: index.php?page=auth');
        exit;
    }
    $_SESSION['pengguna']['nama']  = $akun['nama'];
    $_SESSION['pengguna']['peran'] = $akun['peran'];

    if (in_array($page, $halamanUtama, true) && $akun['peran'] !== 'utama') {
        http_response_code(403);
        exit('Halaman ini hanya untuk admin utama.');
    }
}

if ($page === 'katalog') {
    require __DIR__ . '/view/katalog/katalog.php';
    exit;
}

if ($page === 'beranda') {
    require __DIR__ . '/view/beranda/beranda.php';
    exit;
}

if (!isset($halaman[$page])) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

[$file, $kelas] = $halaman[$page];

if (!is_file(__DIR__ . '/' . $file)) {
    http_response_code(404);
    exit('Modul belum tersedia.');
}

require_once __DIR__ . '/' . $file;

$controller = new $kelas(getKoneksi());

if (!preg_match('/^[a-z]+$/', $aksi) || !is_callable([$controller, $aksi])) {
    http_response_code(404);
    exit('Aksi tidak ditemukan.');
}

$controller->$aksi();
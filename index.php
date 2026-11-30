<?php
// Pintu masuk aplikasi + router sederhana.
// URL: index.php                         -> beranda (pilih menu)
//      index.php?page=peralatan&aksi=index

session_start();

require_once __DIR__ . '/koneksi/koneksi.php';

// Daftar halaman yang diizinkan: page => [file controller, nama kelas]
$halaman = [
    'peralatan' => ['controller/peralatan.php', 'PeralatanController'],
    'penyewa'   => ['controller/penyewa.php',   'PenyewaController'],
    'transaksi' => ['controller/transaksi.php', 'TransaksiController'],
];

$page = $_GET['page'] ?? 'beranda';
$aksi = $_GET['aksi'] ?? 'index';

// Beranda: halaman pilih menu, tidak perlu controller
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

// Hanya method public berhuruf kecil yang boleh dipanggil dari URL
if (!preg_match('/^[a-z]+$/', $aksi) || !is_callable([$controller, $aksi])) {
    http_response_code(404);
    exit('Aksi tidak ditemukan.');
}

$controller->$aksi();
<?php
require_once __DIR__ . '/../model/aktivitas.php';
require_once __DIR__ . '/../model/pengguna.php';

class RiwayatController
{
    private const PER_HALAMAN = 25;

    private AktivitasModel $model;
    private PenggunaModel $pengguna;

    public function __construct(PDO $db)
    {
        $this->model    = new AktivitasModel($db);
        $this->pengguna = new PenggunaModel($db);
    }

    public function index(): void
    {
        $filter = [
            'pengguna' => (int)($_GET['pengguna'] ?? 0) ?: null,
            'modul'    => in_array($_GET['modul'] ?? '', ['auth', 'peralatan', 'penyewa', 'transaksi', 'admin'], true) ? $_GET['modul'] : null,
            'dari'     => $this->tanggal($_GET['dari'] ?? ''),
            'sampai'   => $this->tanggal($_GET['sampai'] ?? ''),
            'kata'     => trim($_GET['kata'] ?? '') ?: null,
        ];

        $total      = $this->model->hitung($filter);
        $perHalaman = self::PER_HALAMAN;
        $jumlahHal  = max(1, (int)ceil($total / $perHalaman));
        $halaman    = min(max(1, (int)($_GET['hal'] ?? 1)), $jumlahHal);

        $daftarRiwayat = $this->model->cari($filter, $perHalaman, ($halaman - 1) * $perHalaman);
        $daftarAdmin   = $this->pengguna->semua();

        require __DIR__ . '/../view/riwayat/dashboard.php';
    }

    private function tanggal(string $tgl): ?string
    {
        $d = DateTime::createFromFormat('Y-m-d', $tgl);
        return ($d !== false && $d->format('Y-m-d') === $tgl) ? $tgl : null;
    }
}

<?php
require_once __DIR__ . '/ikon.php';
$halamanAktif = $halamanAktif ?? '';

$menuUtama = [
    'beranda'   => ['Beranda',   'index.php',                   'beranda'],
    'peralatan' => ['Peralatan', 'index.php?page=peralatan',    'alat'],
    'penyewa'   => ['Penyewa',   'index.php?page=penyewa',      'orang'],
    'transaksi' => ['Transaksi', 'index.php?page=transaksi',    'struk'],
];

if (($_SESSION['pengguna']['peran'] ?? '') === 'utama') {
    $menuUtama['admin']   = ['Admin',   'index.php?page=admin',   'perisai'];
    $menuUtama['riwayat'] = ['Riwayat', 'index.php?page=riwayat', 'riwayat'];
}
?>
<a class="lompat" href="#isi"></a>
<header class="bilah-atas">
    <div class="bilah-isi">
        <a class="merek" href="index.php">
            <span class="merek-nama">Sewa Alat Camping</span>
        </a>
        <nav class="menu-utama" aria-label="Menu utama">
            <?php foreach ($menuUtama as $kunci => [$label, $url, $ik]): ?>
                <a href="<?= $url ?>"<?= $halamanAktif === $kunci ? ' class="aktif" aria-current="page"' : '' ?>>
                    <?= ikon($ik, 17) ?><span><?= $label ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <?php if (!empty($_SESSION['pengguna'])): ?>
            <form method="POST" action="index.php?page=auth&aksi=keluar" class="keluar">
                <span class="keluar-nama"><?= htmlspecialchars($_SESSION['pengguna']['nama']) ?></span>
                <button type="submit" class="tombol tombol-garis tombol-kecil" aria-label="Keluar">
                    <?= ikon('keluar', 16) ?><span class="keluar-teks">Keluar</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</header>
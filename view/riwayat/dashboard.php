<?php
$daftarRiwayat = $daftarRiwayat ?? [];
$daftarAdmin   = $daftarAdmin ?? [];
$filter        = $filter ?? [];
$total         = $total ?? 0;
$halaman       = $halaman ?? 1;
$jumlahHal     = $jumlahHal ?? 1;
$perHalaman    = $perHalaman ?? 25;

$halamanAktif = 'riwayat';
$judul        = 'Riwayat Aktivitas';
$cssModul     = 'riwayat';
$base         = 'index.php?page=riwayat';

require_once __DIR__ . '/../layout/format.php';

$daftarModul = [
    'auth'      => 'Masuk / keluar',
    'peralatan' => 'Peralatan',
    'penyewa'   => 'Penyewa',
    'transaksi' => 'Transaksi',
    'admin'     => 'Kelola admin',
];

// aksi => [label, kelas lencana]
$daftarAksi = [
    'masuk'       => ['Masuk',          'lencana-netral'],
    'keluar'      => ['Keluar',         'lencana-netral'],
    'gagal_masuk' => ['Gagal masuk',    'lencana-awas'],
    'tambah'      => ['Tambah',         'lencana-sukses'],
    'ubah'        => ['Ubah',           'lencana-info'],
    'hapus'       => ['Hapus',          'lencana-bahaya'],
    'kembalikan'  => ['Pengembalian',   'lencana-sukses'],
    'aktifkan'    => ['Aktifkan',       'lencana-sukses'],
    'nonaktifkan' => ['Nonaktifkan',    'lencana-awas'],
];

// Alamat halaman lain dengan filter yang sama
function urlRiwayat(array $filter, int $hal): string
{
    $q = array_filter($filter, fn($v) => $v !== null && $v !== '' && $v !== 0);
    $q['page'] = 'riwayat';
    if ($hal > 1) $q['hal'] = $hal;
    return 'index.php?' . http_build_query($q);
}

$adaFilter = count(array_filter($filter, fn($v) => $v !== null && $v !== '')) > 0;
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main class="halaman" id="isi">
        <div class="judul-halaman">
            <div>
                <h1>Riwayat aktivitas</h1>
                <p>Catatan siapa melakukan apa dan kapan. Data ini tidak bisa diubah atau dihapus dari aplikasi.</p>
            </div>
        </div>

        <!-- FILTER -->
        <form method="GET" action="index.php" class="kartu filter-riwayat">
            <input type="hidden" name="page" value="riwayat">
            <div class="kartu-isi">
                <div class="form-grid filter-grid">
                    <div class="bidang">
                        <label for="f-pengguna">Admin</label>
                        <select id="f-pengguna" name="pengguna">
                            <option value="">Semua admin</option>
                            <?php foreach ($daftarAdmin as $a): ?>
                                <option value="<?= (int)$a['id_pengguna'] ?>" <?= (int)($filter['pengguna'] ?? 0) === (int)$a['id_pengguna'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($a['nama']) ?> (@<?= htmlspecialchars($a['username']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="bidang">
                        <label for="f-modul">Bagian</label>
                        <select id="f-modul" name="modul">
                            <option value="">Semua bagian</option>
                            <?php foreach ($daftarModul as $k => $label): ?>
                                <option value="<?= $k ?>" <?= ($filter['modul'] ?? '') === $k ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="bidang">
                        <label for="f-dari">Dari tanggal</label>
                        <input type="date" id="f-dari" name="dari" value="<?= htmlspecialchars($filter['dari'] ?? '') ?>">
                    </div>
                    <div class="bidang">
                        <label for="f-sampai">Sampai tanggal</label>
                        <input type="date" id="f-sampai" name="sampai" value="<?= htmlspecialchars($filter['sampai'] ?? '') ?>">
                    </div>
                    <div class="bidang penuh">
                        <label for="f-kata">Kata kunci</label>
                        <input type="search" id="f-kata" name="kata" placeholder="Mis. nama alat, nama penyewa, atau username"
                               value="<?= htmlspecialchars($filter['kata'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-aksi">
                    <button type="submit" class="tombol tombol-utama"><?= ikon('cari', 16) ?> Terapkan</button>
                    <?php if ($adaFilter): ?><a href="<?= $base ?>" class="tombol tombol-garis">Reset</a><?php endif; ?>
                </div>
            </div>
        </form>

        <p class="hasil-riwayat redup">
            <?= number_format($total, 0, ',', '.') ?> aktivitas<?= $adaFilter ? ' cocok dengan filter' : ' tercatat' ?>
            <?php if ($total > 0): ?>
                &middot; halaman <?= $halaman ?> dari <?= $jumlahHal ?>
            <?php endif; ?>
        </p>

        <!-- TABEL -->
        <div class="kartu">
            <div class="tabel-bungkus">
                <table id="tabel-riwayat">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Keterangan</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarRiwayat)): ?>
                            <tr><td colspan="5">
                                <div class="kosong">
                                    <?= ikon('kosong', 36) ?>
                                    <strong><?= $adaFilter ? 'Tidak ada aktivitas yang cocok' : 'Belum ada aktivitas' ?></strong>
                                    <?= $adaFilter ? 'Coba longgarkan filter di atas.' : 'Aktivitas admin akan muncul di sini.' ?>
                                </div>
                            </td></tr>
                        <?php endif; ?>

                        <?php foreach ($daftarRiwayat as $r): ?>
                            <?php [$labelAksi, $kelasAksi] = $daftarAksi[$r['aksi']] ?? [ucfirst($r['aksi']), 'lencana-netral']; ?>
                            <tr>
                                <td class="rapat kecil"><?= htmlspecialchars(waktuIndo($r['waktu'])) ?></td>
                                <td class="rapat">
                                    <div class="nama-kuat"><?= htmlspecialchars($r['nama_pengguna'] ?? $r['username']) ?></div>
                                    <div class="redup kecil">
                                        @<?= htmlspecialchars($r['username']) ?><?= $r['id_pengguna'] === null && $r['username'] !== '(kosong)' ? ' · akun dihapus / tidak dikenal' : '' ?>
                                    </div>
                                </td>
                                <td class="rapat">
                                    <span class="lencana <?= $kelasAksi ?>"><?= htmlspecialchars($labelAksi) ?></span>
                                    <div class="redup kecil modul-kecil"><?= htmlspecialchars($daftarModul[$r['modul']] ?? $r['modul']) ?></div>
                                </td>
                                <td class="keterangan"><?= htmlspecialchars($r['keterangan']) ?></td>
                                <td class="rapat redup kecil"><?= htmlspecialchars($r['ip'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($jumlahHal > 1): ?>
            <nav class="nav-halaman" aria-label="Halaman riwayat">
                <?php if ($halaman > 1): ?>
                    <a class="tombol tombol-garis tombol-kecil" href="<?= htmlspecialchars(urlRiwayat($filter, $halaman - 1)) ?>">&larr; Sebelumnya</a>
                <?php endif; ?>
                <span class="redup kecil">Halaman <?= $halaman ?> / <?= $jumlahHal ?></span>
                <?php if ($halaman < $jumlahHal): ?>
                    <a class="tombol tombol-garis tombol-kecil" href="<?= htmlspecialchars(urlRiwayat($filter, $halaman + 1)) ?>">Berikutnya &rarr;</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </main>
</body>
</html>

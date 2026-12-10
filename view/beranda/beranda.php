<?php
$halamanAktif = 'beranda';
$judul        = 'Beranda';
$cssModul     = 'beranda';

$ringkas = ['jenis' => 0, 'unit_total' => 0, 'unit_tersedia' => 0, 'penyewa' => 0, 'aktif' => 0, 'terlambat' => 0, 'hari_ini' => 0];
$perluKembali = [];
$errorDb = null;

try {
    $db = getKoneksi();

    $r = $db->query("SELECT COUNT(*) AS jenis, COALESCE(SUM(stok_total),0) AS unit_total, COALESCE(SUM(stok_tersedia),0) AS unit_tersedia FROM peralatan")->fetch();
    $ringkas['jenis'] = (int)$r['jenis'];
    $ringkas['unit_total'] = (int)$r['unit_total'];
    $ringkas['unit_tersedia'] = (int)$r['unit_tersedia'];

    $ringkas['penyewa'] = (int)$db->query("SELECT COUNT(*) FROM penyewa")->fetchColumn();

    $r = $db->query(
        "SELECT COUNT(*) AS aktif,
                COALESCE(SUM(tgl_kembali_rencana < CURDATE()), 0)  AS terlambat,
                COALESCE(SUM(tgl_kembali_rencana = CURDATE()), 0) AS hari_ini
         FROM transaksi_sewa WHERE status = 'disewa'"
    )->fetch();
    $ringkas['aktif']     = (int)$r['aktif'];
    $ringkas['terlambat'] = (int)$r['terlambat'];
    $ringkas['hari_ini']  = (int)$r['hari_ini'];

    $perluKembali = $db->query(
        "SELECT t.id_transaksi, t.jumlah, t.tgl_kembali_rencana, p.nama AS nama_penyewa, a.nama_alat,
                DATEDIFF(CURDATE(), t.tgl_kembali_rencana) AS selisih
         FROM transaksi_sewa t
         JOIN penyewa p   ON p.id_penyewa = t.id_penyewa
         JOIN peralatan a ON a.id_alat    = t.id_alat
         WHERE t.status = 'disewa'
         ORDER BY t.tgl_kembali_rencana ASC, t.id_transaksi ASC
         LIMIT 5"
    )->fetchAll();
} catch (Throwable $e) {
    $errorDb = 'Data ringkasan belum bisa dimuat. Pastikan database sudah diimpor dan pengaturan di koneksi/koneksi.php benar.';
}

$hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggalHariIni = $hari[(int)date('w')] . ', ' . (int)date('j') . ' ' . $bulan[(int)date('n')] . ' ' . date('Y');
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main id="isi">
        <section class="pahlawan">
            <div class="pahlawan-isi">
                <div class="pahlawan-teks">
                    <h1>Catat Semua Peralatan Penyewaan dan Transaksi</h1>
                    <p>Cek stok alat, simpan data penyewa, dan pantau siapa yang harus mengembalikan apa, tanpa buku catatan.</p>
                    <div class="pahlawan-aksi">
                        <a class="tombol tombol-terang" href="index.php?page=transaksi"><?= ikon('struk') ?> Catat transaksi</a>
                        <a class="tombol tombol-bening" href="index.php?page=peralatan">Lihat stok alat</a>
                    </div>
                </div>

                <aside class="papan" aria-label="Ringkasan hari ini">
                    <div class="papan-tanggal"><?= $tanggalHariIni ?></div>
                    <dl>
                        <div><dt>Sedang disewa</dt><dd><?= $ringkas['aktif'] ?></dd></div>
                        <div><dt>Kembali hari ini</dt><dd><?= $ringkas['hari_ini'] ?></dd></div>
                        <div class="<?= $ringkas['terlambat'] > 0 ? 'papan-awas' : '' ?>"><dt>Terlambat</dt><dd><?= $ringkas['terlambat'] ?></dd></div>
                    </dl>
                </aside>
            </div>
        </section>

        <div class="halaman beranda-isi">
            <?php if ($errorDb): ?>
                <div class="pesan pesan-error" role="alert"><?= ikon('awas', 18) ?><span><?= htmlspecialchars($errorDb) ?></span></div>
            <?php endif; ?>

            <div class="menu">
                <a class="menu-item" href="index.php?page=peralatan">
                    <span class="menu-ikon"><?= ikon('alat', 24) ?></span>
                    <h2>Peralatan</h2>
                    <p>Kelola daftar alat, harga sewa, dan stok yang tersedia.</p>
                    <span class="menu-info"><?= $ringkas['unit_tersedia'] ?> dari <?= $ringkas['unit_total'] ?> unit tersedia</span>
                </a>

                <a class="menu-item" href="index.php?page=penyewa">
                    <span class="menu-ikon"><?= ikon('orang', 24) ?></span>
                    <h2>Penyewa</h2>
                    <p>Simpan kontak dan identitas orang yang menyewa alat.</p>
                    <span class="menu-info"><?= $ringkas['penyewa'] ?> penyewa terdaftar</span>
                </a>

                <a class="menu-item" href="index.php?page=transaksi">
                    <span class="menu-ikon"><?= ikon('struk', 24) ?></span>
                    <h2>Transaksi</h2>
                    <p>Catat sewa baru, pengembalian, dan hitung denda otomatis.</p>
                    <span class="menu-info"><?= $ringkas['aktif'] ?> sewa sedang berjalan</span>
                </a>
            </div>

            <section class="kartu perlu-kembali" aria-labelledby="judul-kembali">
                <div class="kartu-kepala">
                    <h2 id="judul-kembali">Jadwal kembali terdekat</h2>
                    <a class="tombol tombol-garis tombol-kecil" href="index.php?page=transaksi">Semua transaksi</a>
                </div>

                <?php if (empty($perluKembali)): ?>
                    <div class="kosong">
                        <?= ikon('kosong', 36) ?>
                        <strong>Tidak ada alat yang sedang disewa</strong>
                        Semua alat ada di gudang.
                    </div>
                <?php else: ?>
                    <div class="tabel-bungkus">
                        <table>
                            <thead>
                                <tr><th>Penyewa</th><th>Alat</th><th>Harus kembali</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($perluKembali as $t): ?>
                                    <?php $selisih = (int)$t['selisih']; ?>
                                    <tr>
                                        <td class="nama-kuat"><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                        <td><?= htmlspecialchars($t['nama_alat']) ?> <span class="redup">x<?= (int)$t['jumlah'] ?></span></td>
                                        <td class="rapat"><?= date('d/m/Y', strtotime($t['tgl_kembali_rencana'])) ?></td>
                                        <td class="rapat">
                                            <?php if ($selisih > 0): ?>
                                                <span class="lencana lencana-awas"><?= ikon('awas', 13) ?> Terlambat <?= $selisih ?> hari</span>
                                            <?php elseif ($selisih === 0): ?>
                                                <span class="lencana lencana-awas"><?= ikon('jam', 13) ?> Hari ini</span>
                                            <?php else: ?>
                                                <span class="lencana lencana-info"><?= -$selisih ?> hari lagi</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</body>
</html>

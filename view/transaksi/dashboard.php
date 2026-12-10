<?php
$daftarTransaksi = $daftarTransaksi ?? [];
$daftarPenyewa   = $daftarPenyewa ?? [];
$daftarAlat      = $daftarAlat ?? [];
$dataEdit        = $dataEdit ?? null;
$pesan           = $pesan ?? null;

$halamanAktif = 'transaksi';
$judul        = 'Data Transaksi';
$cssModul     = 'transaksi';

$base = 'index.php?page=transaksi';

$persenDenda = class_exists('TransaksiModel') ? TransaksiModel::DENDA_PERSEN_PER_HARI : 50;
$hariIni     = date('Y-m-d');

// Tanggal ala Indonesia: 2026-12-07 -> "7 Des 2026"
if (!function_exists('tglIndo')) {
    function tglIndo(?string $tgl, bool $denganTahun = true): string
    {
        if (!$tgl) return '-';
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $d = DateTime::createFromFormat('Y-m-d', $tgl);
        if (!$d) return $tgl;
        return (int)$d->format('j') . ' ' . $bulan[(int)$d->format('n')] . ($denganTahun ? ' ' . $d->format('Y') : '');
    }
}

// Siapkan data tiap baris: terlambat atau tidak, berapa hari, perkiraan denda bila dikembalikan hari ini
$jumlahAktif = $jumlahTerlambat = $jumlahSelesai = 0;
$pendapatan  = 0.0;
foreach ($daftarTransaksi as $k => $t) {
    $telat = 0;
    if ($t['status'] === 'disewa' && $t['tgl_kembali_rencana'] < $hariIni) {
        $telat = (new DateTime($t['tgl_kembali_rencana']))->diff(new DateTime($hariIni))->days;
    }
    $daftarTransaksi[$k]['hari_telat']    = $telat;
    $daftarTransaksi[$k]['perkiraan_denda'] = $telat * (float)$t['harga_per_hari'] * (int)$t['jumlah'] * ($persenDenda / 100);

    if ($t['status'] === 'disewa') {
        $jumlahAktif++;
        if ($telat > 0) $jumlahTerlambat++;
    } else {
        $jumlahSelesai++;
        $pendapatan += (float)$t['total_biaya'] + (float)$t['denda'];
    }
}
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main class="halaman" id="isi">
        <div class="judul-halaman">
            <div>
                <h1>Transaksi</h1>
                <p>Catat sewa baru, pantau jadwal kembali, dan tandai alat yang sudah dikembalikan.</p>
            </div>
            <button type="button" class="tombol tombol-utama" id="tombol-tambah">
                <?= ikon('tambah') ?> Tambah transaksi
            </button>
        </div>

        <?php require __DIR__ . '/../layout/pesan.php'; ?>

        <!-- FORM -->
        <section class="kartu form-kartu" id="formCard" aria-labelledby="judul-form" <?= $dataEdit ? '' : 'hidden' ?>>
            <div class="kartu-kepala">
                <h2 id="judul-form"><?= $dataEdit ? 'Ubah transaksi' : 'Tambah transaksi' ?></h2>
            </div>

            <div class="kartu-isi">
                <form method="POST"
                      action="<?= $base ?>&aksi=<?= $dataEdit ? 'update' : 'simpan' ?>"
                      id="formTransaksi"
                      <?php if ($dataEdit): ?>data-harga="<?= htmlspecialchars((string)$dataEdit['harga_per_hari']) ?>" data-jumlah="<?= (int)$dataEdit['jumlah'] ?>"<?php endif; ?>>

                    <?php if ($dataEdit): ?>
                        <input type="hidden" name="id_transaksi" value="<?= (int)$dataEdit['id_transaksi'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="bidang penuh">
                            <label for="id_penyewa">Penyewa</label>
                            <select name="id_penyewa" id="id_penyewa" required>
                                <option value="">-- Pilih penyewa --</option>
                                <?php foreach ($daftarPenyewa as $p): ?>
                                    <option value="<?= (int)$p['id_penyewa'] ?>"
                                        <?= ($dataEdit && $dataEdit['id_penyewa'] == $p['id_penyewa']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($daftarPenyewa)): ?>
                                <p class="bantuan">Belum ada penyewa. <a href="index.php?page=penyewa">Tambahkan penyewa dulu</a>.</p>
                            <?php endif; ?>
                        </div>

                        <?php if ($dataEdit): ?>
                            <div class="bidang">
                                <label for="alat_tetap">Peralatan</label>
                                <input type="text" id="alat_tetap" disabled value="<?= htmlspecialchars($dataEdit['nama_alat']) ?>">
                                <p class="bantuan">Alat dan jumlah tidak bisa diubah. Hapus lalu buat transaksi baru kalau salah.</p>
                            </div>
                            <div class="bidang">
                                <label for="jumlah_tetap">Jumlah</label>
                                <input type="text" id="jumlah_tetap" disabled value="<?= (int)$dataEdit['jumlah'] ?>">
                            </div>
                        <?php else: ?>
                            <div class="bidang">
                                <label for="id_alat">Peralatan</label>
                                <select name="id_alat" id="id_alat" required>
                                    <option value="">-- Pilih peralatan --</option>
                                    <?php foreach ($daftarAlat as $a): ?>
                                        <option value="<?= (int)$a['id_alat'] ?>"
                                                data-harga="<?= htmlspecialchars((string)$a['harga_per_hari']) ?>"
                                                data-stok="<?= (int)$a['stok_tersedia'] ?>">
                                            <?= htmlspecialchars($a['nama_alat']) ?>
                                            (stok: <?= (int)$a['stok_tersedia'] ?>,
                                            Rp <?= number_format($a['harga_per_hari'], 0, ',', '.') ?>/hari)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($daftarAlat)): ?>
                                    <p class="bantuan">Semua alat sedang habis atau belum ada data alat.</p>
                                <?php endif; ?>
                            </div>
                            <div class="bidang">
                                <label for="jumlah">Jumlah</label>
                                <input type="number" id="jumlah" name="jumlah" min="1" value="1" required>
                                <p class="bantuan" id="info-stok"></p>
                            </div>
                        <?php endif; ?>

                        <div class="bidang">
                            <label for="tanggalSewa">Tanggal sewa</label>
                            <input type="date" name="tgl_sewa" id="tanggalSewa"
                                   value="<?= htmlspecialchars($dataEdit['tgl_sewa'] ?? date('Y-m-d')) ?>" required>
                        </div>

                        <div class="bidang">
                            <label for="tanggalKembali">Tanggal kembali (rencana)</label>
                            <input type="date" name="tgl_kembali_rencana" id="tanggalKembali"
                                   value="<?= htmlspecialchars($dataEdit['tgl_kembali_rencana'] ?? '') ?>" required>
                        </div>

                        <div class="penuh">
                            <div class="hitung" id="hitung-biaya" aria-live="polite" hidden></div>
                            <p class="bantuan">
                                Total biaya dihitung otomatis (hari x harga x jumlah), minimal 1 hari. Status awal: disewa.
                                Terlambat kembali kena denda <?= (int)$persenDenda ?>% dari harga sewa per hari, untuk setiap hari terlambat.
                            </p>
                        </div>
                    </div>

                    <div class="form-aksi">
                        <button type="submit" class="tombol tombol-utama">
                            <?= $dataEdit ? ikon('cek') . ' Simpan perubahan' : ikon('tambah') . ' Tambah transaksi' ?>
                        </button>
                        <a href="<?= $base ?>" class="tombol tombol-garis">Batal</a>
                    </div>
                </form>
            </div>
        </section>

        <dl class="ringkasan">
            <div class="ringkasan-item"><dt>Sedang disewa</dt><dd><?= $jumlahAktif ?></dd></div>
            <div class="ringkasan-item<?= $jumlahTerlambat > 0 ? ' perhatian' : '' ?>"><dt>Terlambat kembali</dt><dd><?= $jumlahTerlambat ?></dd></div>
            <div class="ringkasan-item"><dt>Sudah dikembalikan</dt><dd><?= $jumlahSelesai ?></dd></div>
            <div class="ringkasan-item"><dt>Pendapatan (selesai)</dt><dd class="uang">Rp <?= number_format($pendapatan, 0, ',', '.') ?></dd></div>
        </dl>

        <div class="bilah-alat">
            <div class="kotak-cari">
                <?= ikon('cari', 17) ?>
                <input type="search" placeholder="Cari penyewa, alat, atau ID" aria-label="Cari transaksi" data-cari-tabel="tabel-transaksi">
            </div>
            <div class="chip-grup" role="group" aria-label="Filter status">
                <button type="button" class="chip" aria-pressed="true"  data-filter-tabel="tabel-transaksi" data-filter-nilai="">Semua</button>
                <button type="button" class="chip" aria-pressed="false" data-filter-tabel="tabel-transaksi" data-filter-nilai="disewa">Disewa</button>
                <button type="button" class="chip" aria-pressed="false" data-filter-tabel="tabel-transaksi" data-filter-nilai="terlambat">Terlambat</button>
                <button type="button" class="chip" aria-pressed="false" data-filter-tabel="tabel-transaksi" data-filter-nilai="dikembalikan">Dikembalikan</button>
            </div>
        </div>

        <!-- TABEL -->
        <div class="kartu">
            <div class="tabel-bungkus">
                <table id="tabel-transaksi">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Penyewa</th>
                            <th>Peralatan</th>
                            <th>Periode</th>
                            <th class="angka">Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($daftarTransaksi)): ?>
                            <tr data-kosong="1"><td colspan="7">
                                <div class="kosong">
                                    <?= ikon('kosong', 36) ?>
                                    <strong>Belum ada transaksi</strong>
                                    Klik Tambah transaksi untuk mencatat sewa pertama.
                                </div>
                            </td></tr>
                        <?php endif; ?>

                        <?php foreach ($daftarTransaksi as $t): ?>
                            <?php
                            $selesai  = $t['status'] === 'dikembalikan';
                            $telat    = (int)$t['hari_telat'];
                            $hariIniJatuhTempo = !$selesai && $t['tgl_kembali_rencana'] === $hariIni;
                            $kelompok = $selesai ? 'dikembalikan' : ($telat > 0 ? 'disewa terlambat' : 'disewa');
                            ?>
                            <tr data-kelompok="<?= $kelompok ?>"<?= ($dataEdit && (int)$dataEdit['id_transaksi'] === (int)$t['id_transaksi']) ? ' class="sedang-diubah"' : '' ?>>
                                <td class="rapat nama-kuat">TRX-<?= str_pad($t['id_transaksi'], 3, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                <td>
                                    <div class="nama-kuat"><?= htmlspecialchars($t['nama_alat']) ?></div>
                                    <div class="redup kecil"><?= (int)$t['jumlah'] ?> unit</div>
                                </td>
                                <td class="rapat">
                                    <?php $tahunBeda = substr($t['tgl_sewa'], 0, 4) !== substr($t['tgl_kembali_rencana'], 0, 4); ?>
                                    <div><?= tglIndo($t['tgl_sewa'], $tahunBeda) ?> &rarr; <?= tglIndo($t['tgl_kembali_rencana']) ?></div>
                                    <?php if ($selesai): ?>
                                        <div class="redup kecil">Dikembalikan <?= tglIndo($t['tgl_kembali_aktual']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="angka rapat">
                                    <div>Rp <?= number_format($t['total_biaya'], 0, ',', '.') ?></div>
                                    <?php if ((float)$t['denda'] > 0): ?>
                                        <div class="kecil denda">+ denda Rp <?= number_format($t['denda'], 0, ',', '.') ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="rapat">
                                    <?php if ($selesai): ?>
                                        <span class="lencana lencana-sukses">Dikembalikan</span>
                                    <?php elseif ($telat > 0): ?>
                                        <span class="lencana lencana-awas"><?= ikon('awas', 13) ?> Terlambat <?= $telat ?> hari</span>
                                    <?php elseif ($hariIniJatuhTempo): ?>
                                        <span class="lencana lencana-awas"><?= ikon('jam', 13) ?> Kembali hari ini</span>
                                    <?php else: ?>
                                        <span class="lencana lencana-info">Disewa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="aksi-baris">
                                            <a href="<?= $base ?>&aksi=struk&id=<?= (int)$t['id_transaksi'] ?>"
                                            target="_blank" rel="noopener"
                                            class="tombol tombol-kecil tombol-garis tombol-ikon" title="Cetak struk" aria-label="Cetak struk">
                                            <?= ikon('struk', 15) ?>
                                            </a>
                                        <?php if (!$selesai): ?>
                                            <a href="<?= $base ?>&aksi=ubah&id=<?= (int)$t['id_transaksi'] ?>"
                                               class="tombol tombol-kecil tombol-ubah tombol-ikon" title="Ubah tanggal atau penyewa" aria-label="Ubah transaksi">
                                                <?= ikon('ubah', 15) ?>
                                            </a>

                                            <form method="POST" action="<?= $base ?>&aksi=kembalikan"
                                                  data-judul-konfirmasi="Tandai sudah dikembalikan?"
                                                  data-konfirmasi="<?= htmlspecialchars($t['nama_alat']) ?> (<?= (int)$t['jumlah'] ?> unit) dicatat kembali hari ini.<?= $telat > 0 ? ' Terlambat ' . $telat . ' hari, denda sekitar Rp ' . number_format($t['perkiraan_denda'], 0, ',', '.') . '.' : '' ?> Stok alat akan dikembalikan."
                                                  data-tombol-konfirmasi="Ya, sudah kembali" data-gaya-konfirmasi="utama">
                                                <input type="hidden" name="id_transaksi" value="<?= (int)$t['id_transaksi'] ?>">
                                                <button class="tombol tombol-kecil tombol-selesai" title="Tandai dikembalikan">
                                                    <?= ikon('kembali', 15) ?> Kembali
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <form method="POST" action="<?= $base ?>&aksi=proseshapus"
                                              data-judul-konfirmasi="Hapus transaksi ini?"
                                              data-konfirmasi="TRX-<?= str_pad($t['id_transaksi'], 3, '0', STR_PAD_LEFT) ?> akan dihapus permanen.<?= !$selesai ? ' Stok alat yang sedang disewa dikembalikan.' : '' ?>"
                                              data-tombol-konfirmasi="Ya, hapus">
                                            <input type="hidden" name="id_transaksi" value="<?= (int)$t['id_transaksi'] ?>">
                                            <button class="tombol tombol-kecil tombol-hapus tombol-ikon" title="Hapus" aria-label="Hapus transaksi">
                                                <?= ikon('hapus', 15) ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="tak-ada-hasil" hidden><td colspan="7">
                            <div class="kosong"><strong>Tidak ada transaksi yang cocok</strong>Coba kata kunci atau status lain.</div>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="ui/transaksi.js"></script>
</body>
</html>

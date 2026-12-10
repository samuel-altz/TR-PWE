<!-- dashboard -->
<?php
$daftarPenyewa = $daftarPenyewa ?? [];
$dataEdit      = $dataEdit ?? null;
$inputLama     = $inputLama ?? null;
$pesan         = $pesan ?? null;

$halamanAktif = 'penyewa';
$judul        = 'Data Penyewa';
$cssModul     = 'penyewa';
$base         = 'index.php?page=penyewa';

// Form terbuka kalau sedang mengubah, atau ada isian lama dari simpan yang gagal
$formTerbuka = $dataEdit !== null || $inputLama !== null;
$isi         = $inputLama ?? $dataEdit ?? ['nama' => '', 'no_telp' => '', 'alamat' => '', 'no_identitas' => ''];

$sedangMenyewa = 0;
foreach ($daftarPenyewa as $p) {
    if ((int)$p['sedang_disewa'] > 0) $sedangMenyewa++;
}

function inisial(string $nama): string
{
    $kata = preg_split('/\s+/', trim($nama));
    $hasil = mb_strtoupper(mb_substr($kata[0] ?? '', 0, 1));
    if (count($kata) > 1) {
        $hasil .= mb_strtoupper(mb_substr(end($kata), 0, 1));
    }
    return $hasil;
}
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main class="halaman" id="isi">
        <div class="judul-halaman">
            <div>
                <h1>Penyewa</h1>
                <p>Data orang yang menyewa alat, lengkap dengan kontak dan riwayat sewanya.</p>
            </div>
            <button type="button" class="tombol tombol-utama" id="tombol-tambah">
                <?= ikon('tambah') ?> Tambah penyewa
            </button>
        </div>

        <?php require __DIR__ . '/../layout/pesan.php'; ?>

        <section class="kartu form-kartu" id="formCard" aria-labelledby="judul-form" <?= $formTerbuka ? '' : 'hidden' ?>>
            <div class="kartu-kepala">
                <h2 id="judul-form"><?= $dataEdit ? 'Ubah penyewa' : 'Tambah penyewa' ?></h2>
            </div>
            <div class="kartu-isi">
                <form method="POST" action="<?= $base ?>&aksi=<?= $dataEdit ? 'update' : 'simpan' ?>" id="formPenyewa">
                    <?php if ($dataEdit): ?>
                        <input type="hidden" name="id_penyewa" value="<?= (int)$dataEdit['id_penyewa'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="bidang">
                            <label for="nama">Nama lengkap</label>
                            <input type="text" id="nama" name="nama" maxlength="100" required
                                   value="<?= htmlspecialchars($isi['nama']) ?>">
                        </div>

                        <div class="bidang">
                            <label for="no_telp">No. telepon</label>
                            <input type="tel" id="no_telp" name="no_telp" maxlength="20" required
                                   placeholder="08xxxxxxxxxx" value="<?= htmlspecialchars($isi['no_telp']) ?>">
                        </div>

                        <div class="bidang penuh">
                            <label for="no_identitas">No. identitas (NIK)</label>
                            <input type="text" id="no_identitas" name="no_identitas" maxlength="20" required
                                   inputmode="numeric" autocomplete="off" value="<?= htmlspecialchars($isi['no_identitas']) ?>">
                            <p class="bantuan">Satu NIK hanya bisa dipakai satu penyewa.</p>
                        </div>

                        <div class="bidang penuh">
                            <label for="alamat">Alamat</label>
                            <textarea id="alamat" name="alamat" maxlength="255" required><?= htmlspecialchars($isi['alamat']) ?></textarea>
                        </div>
                    </div>

                    <div class="form-aksi">
                        <button type="submit" class="tombol tombol-utama">
                            <?= $dataEdit ? ikon('cek') . ' Simpan perubahan' : ikon('tambah') . ' Tambah penyewa' ?>
                        </button>
                        <a href="<?= $base ?>" class="tombol tombol-garis">Batal</a>
                    </div>
                </form>
            </div>
        </section>

        <dl class="ringkasan">
            <div class="ringkasan-item"><dt>Total penyewa</dt><dd><?= count($daftarPenyewa) ?></dd></div>
            <div class="ringkasan-item"><dt>Sedang menyewa</dt><dd><?= $sedangMenyewa ?></dd></div>
        </dl>

        <div class="bilah-alat">
            <div class="kotak-cari">
                <?= ikon('cari', 17) ?>
                <input type="search" placeholder="Cari nama, telepon, atau NIK" aria-label="Cari penyewa" data-cari-tabel="tabel-penyewa">
            </div>
        </div>

        <div class="kartu">
            <div class="tabel-bungkus">
                <table id="tabel-penyewa">
                    <thead>
                        <tr>
                            <th>Penyewa</th>
                            <th>Kontak</th>
                            <th>No. identitas</th>
                            <th>Riwayat sewa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarPenyewa)): ?>
                            <tr data-kosong="1"><td colspan="5">
                                <div class="kosong">
                                    <?= ikon('kosong', 36) ?>
                                    <strong>Belum ada penyewa</strong>
                                    Tambahkan penyewa dulu sebelum mencatat transaksi sewa.
                                </div>
                            </td></tr>
                        <?php endif; ?>

                        <?php foreach ($daftarPenyewa as $p): ?>
                            <?php $punyaRiwayat = (int)$p['total_transaksi'] > 0; ?>
                            <tr<?= ($dataEdit && (int)$dataEdit['id_penyewa'] === (int)$p['id_penyewa']) ? ' class="sedang-diubah"' : '' ?>>
                                <td>
                                    <div class="penyewa-sel">
                                        <span class="avatar" aria-hidden="true"><?= htmlspecialchars(inisial($p['nama'])) ?></span>
                                        <div>
                                            <div class="nama-kuat"><?= htmlspecialchars($p['nama']) ?></div>
                                            <div class="redup kecil alamat"><?= htmlspecialchars($p['alamat']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="rapat"><a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $p['no_telp'])) ?>"><?= htmlspecialchars($p['no_telp']) ?></a></td>
                                <td class="rapat"><?= htmlspecialchars($p['no_identitas']) ?></td>
                                <td class="rapat">
                                    <?php if ((int)$p['sedang_disewa'] > 0): ?>
                                        <span class="lencana lencana-info"><?= (int)$p['sedang_disewa'] ?> sedang disewa</span>
                                    <?php elseif ($punyaRiwayat): ?>
                                        <span class="lencana lencana-netral"><?= (int)$p['total_transaksi'] ?> transaksi selesai</span>
                                    <?php else: ?>
                                        <span class="redup kecil">Belum pernah menyewa</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="aksi-baris">
                                        <a class="tombol tombol-kecil tombol-ubah" href="<?= $base ?>&aksi=ubah&id=<?= (int)$p['id_penyewa'] ?>">
                                            <?= ikon('ubah', 15) ?> Ubah
                                        </a>
                                        <form method="POST" action="<?= $base ?>&aksi=proseshapus"
                                              data-judul-konfirmasi="Hapus penyewa ini?"
                                              data-konfirmasi="<?= htmlspecialchars($p['nama']) ?> akan dihapus permanen dari daftar penyewa."
                                              data-tombol-konfirmasi="Ya, hapus">
                                            <input type="hidden" name="id_penyewa" value="<?= (int)$p['id_penyewa'] ?>">
                                            <button type="submit" class="tombol tombol-kecil tombol-hapus"
                                                <?= $punyaRiwayat ? 'disabled title="Tidak bisa dihapus: punya riwayat transaksi"' : '' ?>>
                                                <?= ikon('hapus', 15) ?> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="tak-ada-hasil" hidden><td colspan="5">
                            <div class="kosong"><strong>Tidak ada penyewa yang cocok</strong>Coba nama, nomor telepon, atau NIK lain.</div>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="ui/penyewa.js"></script>
</body>
</html>

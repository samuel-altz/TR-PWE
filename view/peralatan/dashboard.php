<?php
$menuAktif    = 'index';
$halamanAktif = 'peralatan';
$judul        = 'Data Peralatan';
$cssModul     = 'peralatan';

$totalUnit = 0; $unitTersedia = 0; $habis = 0; $kategori = [];
foreach ($daftarAlat as $a) {
    $totalUnit    += (int)$a['stok_total'];
    $unitTersedia += (int)$a['stok_tersedia'];
    if ((int)$a['stok_tersedia'] === 0) $habis++;
    $kategori[$a['kategori']] = true;
}
ksort($kategori);
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main class="halaman" id="isi">
        <!-- Header Halaman -->
        <div class="judul-halaman">
            <div>
                <h1>Peralatan</h1>
                <p>Semua alat yang bisa disewa, lengkap dengan stok yang masih tersedia.</p>
            </div>
            <button type="button" class="tombol tombol-utama" id="tombol-buka-tambah">
                <?= ikon('tambah') ?> Tambah alat
            </button>
        </div>

        <?php require __DIR__ . '/../layout/pesan.php'; ?>

        <!-- Ringkasan Statistik -->
        <dl class="ringkasan">
            <div class="ringkasan-item"><dt>Jenis alat</dt><dd><?= count($daftarAlat) ?></dd></div>
            <div class="ringkasan-item"><dt>Unit tersedia</dt><dd><?= $unitTersedia ?> <span class="redup kecil">dari <?= $totalUnit ?></span></dd></div>
            <div class="ringkasan-item"><dt>Sedang disewa</dt><dd><?= $totalUnit - $unitTersedia ?></dd></div>
            <?php if ($habis > 0): ?>
                <div class="ringkasan-item perhatian"><dt>Stok habis</dt><dd><?= $habis ?> <span class="kecil">jenis</span></dd></div>
            <?php endif; ?>
        </dl>

        <!-- Pencarian & Filter -->
        <div class="bilah-alat">
            <div class="kotak-cari">
                <?= ikon('cari', 17) ?>
                <input type="search" placeholder="Cari nama atau kategori alat" aria-label="Cari alat" data-cari-tabel="tabel-alat">
            </div>
            <?php if (count($kategori) > 1): ?>
                <div class="chip-grup" role="group" aria-label="Filter kategori">
                    <button type="button" class="chip" aria-pressed="true" data-filter-tabel="tabel-alat" data-filter-nilai="">Semua</button>
                    <?php foreach (array_keys($kategori) as $k): ?>
                        <button type="button" class="chip" aria-pressed="false" data-filter-tabel="tabel-alat"
                                data-filter-nilai="<?= htmlspecialchars(strtolower($k)) ?>"><?= htmlspecialchars($k) ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tabel Data -->
        <div class="kartu">
            <div class="tabel-bungkus">
                <table id="tabel-alat">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok (tersedia / total)</th>
                            <th class="angka">Harga / hari</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarAlat)): ?>
                            <tr data-kosong="1"><td colspan="6">
                                <div class="kosong">
                                    <?= ikon('kosong', 36) ?>
                                    <strong>Belum ada data alat</strong>
                                    <a href="#" onclick="document.getElementById('tombol-buka-tambah').click(); return false;">Tambahkan alat pertama</a>
                                </div>
                            </td></tr>
                        <?php endif; ?>

                        <?php foreach ($daftarAlat as $i => $a): ?>
                            <tr data-kelompok="<?= htmlspecialchars(strtolower($a['kategori'])) ?>">
                                <td class="redup"><?= $i + 1 ?></td>
                                <td class="nama-kuat"><?= htmlspecialchars($a['nama_alat']) ?></td>
                                <td><span class="lencana lencana-netral"><?= htmlspecialchars($a['kategori']) ?></span></td>
                                <td>
                                    <?php 
                                    // Logika Progress Bar Stok (Pengganti sel_stok.php)
                                    $stokTersedia = (int)$a['stok_tersedia'];
                                    $stokTotal    = (int)$a['stok_total'];
                                    $persen = $stokTotal > 0 ? ($stokTersedia / $stokTotal) * 100 : 0;
                                    
                                    $kelasBar = '';
                                    if ($stokTersedia === 0) {
                                        $kelasBar = 'habis';
                                    } elseif ($persen <= 30) {
                                        $kelasBar = 'menipis';
                                    }
                                    ?>
                                    <div class="stok">
                                        <span class="stok-angka"><?= $stokTersedia ?> / <?= $stokTotal ?></span>
                                        <div class="stok-bar <?= $kelasBar ?>" title="<?= round($persen) ?>% tersedia">
                                            <i style="width: <?= $persen ?>%"></i>
                                        </div>
                                    </div>
                                </td>
                                <td class="angka rapat">Rp <?= number_format((float)$a['harga_per_hari'], 0, ',', '.') ?></td>
                                <td>
                                    <div class="aksi-baris">
                                        <!-- Tombol Ubah memicu JS untuk buka modal -->
                                        <button type="button" class="tombol tombol-kecil tombol-ubah" 
                                                data-aksi="ubah" 
                                                data-id="<?= (int)$a['id_alat'] ?>"
                                                data-nama="<?= htmlspecialchars($a['nama_alat']) ?>"
                                                data-kategori="<?= htmlspecialchars($a['kategori']) ?>"
                                                data-stok="<?= (int)$a['stok_total'] ?>"
                                                data-harga="<?= htmlspecialchars((string)$a['harga_per_hari']) ?>"
                                                data-disewa="<?= (int)$a['stok_total'] - (int)$a['stok_tersedia'] ?>">
                                            <?= ikon('ubah', 15) ?> Ubah
                                        </button>
                                        
                                        <!-- Form Hapus -->
                                        <form method="POST" action="index.php?page=peralatan&aksi=proseshapus"
                                              data-judul-konfirmasi="Hapus alat ini?"
                                              data-konfirmasi="<?= htmlspecialchars($a['nama_alat']) ?> akan dihapus permanen."
                                              data-tombol-konfirmasi="Ya, hapus">
                                            <input type="hidden" name="id_alat" value="<?= (int)$a['id_alat'] ?>">
                                            <button type="submit" class="tombol tombol-kecil tombol-hapus">
                                                <?= ikon('hapus', 15) ?> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="tak-ada-hasil" hidden><td colspan="6">
                            <div class="kosong"><strong>Tidak ada alat yang cocok</strong>Coba kata kunci atau kategori lain.</div>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

 <dialog id="modal-alat" class="konfirmasi" style="width: min(600px, calc(100vw - 32px));">
    <form method="POST" id="form-alat" action="index.php?page=peralatan&aksi=simpan" enctype="multipart/form-data">
        <div class="konfirmasi-isi">
            <h2 id="modal-judul">Tambah alat</h2>
            <input type="hidden" name="id_alat" id="modal-id" value="">
            
            <div class="form-grid" style="margin-top: 16px;">
                <div class="bidang penuh">
                    <label for="nama_alat">Nama alat</label>
                    <input type="text" id="nama_alat" name="nama_alat" maxlength="100" placeholder="Contoh: Tenda Dome 4 Orang" required>
                </div>

                <div class="bidang">
                    <label for="kategori">Kategori</label>
                    <input type="text" id="kategori" name="kategori" maxlength="50" placeholder="Contoh: Tenda" list="daftar-kategori" required>
                    <datalist id="daftar-kategori">
                        <option value="Tenda"><option value="Perlengkapan Tidur"><option value="Masak">
                        <option value="Tas"><option value="Penerangan"><option value="Perlengkapan Santai">
                    </datalist>
                </div>

                <div class="bidang">
                    <label for="stok_total">Stok total</label>
                    <input type="number" id="stok_total" name="stok_total" min="0" step="1" placeholder="0" required>
                    <p class="bantuan" id="modal-info-disewa" style="display:none; color:var(--api);"></p>
                </div>

                <div class="bidang penuh">
                    <label for="harga_per_hari">Harga sewa per hari (Rp)</label>
                    <input type="number" id="harga_per_hari" name="harga_per_hari" min="0" step="1000" placeholder="0" required>
                </div>

                <div class="bidang penuh">
                    <label for="gambar">Foto Alat (Opsional)</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <p class="bantuan" id="modal-info-gambar" style="display:none;">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                </div>
            </div>
        </div>
        <div class="konfirmasi-aksi">
            <button type="button" class="tombol tombol-garis" id="tombol-tutup-modal">Batal</button>
            <button type="submit" class="tombol tombol-utama" id="modal-tombol-simpan">Tambah alat</button>
        </div>
    </form>
</dialog>

    <!-- Script khusus halaman ini -->
    <script src="ui/peralatan.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('modal-alat');
            var form = document.getElementById('form-alat');
            var judul = document.getElementById('modal-judul');
            var inputId = document.getElementById('modal-id');
            var infoDisewa = document.getElementById('modal-info-disewa');
            var btnSimpan = document.getElementById('modal-tombol-simpan');

            // Tombol Tambah
            document.getElementById('tombol-buka-tambah').addEventListener('click', function() {
                form.reset();
                form.action = 'index.php?page=peralatan&aksi=simpan';
                judul.textContent = 'Tambah alat';
                btnSimpan.textContent = 'Tambah alat';
                inputId.value = '';
                infoDisewa.style.display = 'none';
                modal.showModal();
                document.getElementById('nama_alat').focus();
            });

            // Tombol Ubah
            document.querySelectorAll('[data-aksi="ubah"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var data = this.dataset;
                    form.reset();
                    form.action = 'index.php?page=peralatan&aksi=update';
                    judul.textContent = 'Ubah alat';
                    btnSimpan.textContent = 'Simpan perubahan';
                    
                    inputId.value = data.id;
                    document.getElementById('nama_alat').value = data.nama;
                    document.getElementById('kategori').value = data.kategori;
                    document.getElementById('stok_total').value = data.stok;
                    document.getElementById('harga_per_hari').value = data.harga;
                    
                    if (parseInt(data.disewa) > 0) {
                        infoDisewa.textContent = 'Sedang disewa: ' + data.disewa + '. Stok total tidak bisa lebih kecil dari ini.';
                        infoDisewa.style.display = 'block';
                    } else {
                        infoDisewa.style.display = 'none';
                    }
                    
                    modal.showModal();
                    document.getElementById('nama_alat').focus();
                });
            });

            // Tombol Batal
            document.getElementById('tombol-tutup-modal').addEventListener('click', function() {
                modal.close();
            });
        });
    </script>
</body>
</html>
<?php
$menuAktif    = 'index';
$halamanAktif = 'admin';
$judul        = 'Kelola Admin';
$cssModul     = 'admin';

// Data dari controller
$daftarAdmin = $daftarAdmin ?? [];
$totalAdmin  = count($daftarAdmin);
$idSaya      = $_SESSION['pengguna']['id'] ?? 0;
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body>
    <?php require __DIR__ . '/../layout/navbar.php'; ?>

    <main class="halaman" id="isi">
        <div class="judul-halaman">
            <div>
                <h1>Kelola Admin</h1>
                <p>Atur siapa saja yang bisa masuk ke aplikasi. Setiap aksi mereka tercatat di riwayat aktivitas.</p>
            </div>
            <button type="button" class="tombol tombol-utama" id="tombol-buka-tambah">
                <?= ikon('tambah') ?> Tambah admin
            </button>
        </div>

        <?php require __DIR__ . '/../layout/pesan.php'; ?>

        <dl class="ringkasan">
            <div class="ringkasan-item"><dt>Total admin</dt><dd><?= $totalAdmin ?></dd></div>
            <div class="ringkasan-item"><dt>Aktif</dt><dd><?= $totalAdmin ?></dd></div>
        </dl>

        <div class="kartu">
            <div class="tabel-bungkus">
                <table id="tabel-admin">
                    <thead>
                        <tr>
                            <th>Admin</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Terakhir masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarAdmin as $ad): ?>
                            <?php $adalahSaya = ((int)$ad['id_pengguna'] === (int)$idSaya); ?>
                            <tr>
                                <td>
                                    <div class="penyewa-sel">
                                        <span class="avatar" aria-hidden="true">
                                            <?= strtoupper(substr($ad['nama'], 0, 1)) ?>
                                        </span>
                                        <div>
                                            <div class="nama-kuat"><?= htmlspecialchars($ad['nama']) ?> <?= $adalahSaya ? '<span class="redup kecil">(Kamu)</span>' : '' ?></div>
                                            <div class="redup kecil">@<?= htmlspecialchars($ad['username']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="lencana <?= $ad['peran'] === 'utama' ? 'lencana-info' : 'lencana-netral' ?>">
                                        <?= $ad['peran'] === 'utama' ? 'Admin Utama' : 'Admin' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (isset($ad['aktif']) && !$ad['aktif']): ?>
                                        <span class="lencana lencana-bahaya">Nonaktif</span>
                                    <?php else: ?>
                                        <span class="lencana lencana-sukses">Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="rapat redup kecil">
                                    <?= isset($ad['terakhir_masuk']) && $ad['terakhir_masuk'] ? date('d M Y, H:i', strtotime($ad['terakhir_masuk'])) : '-' ?>
                                </td>
                                <td>
                                    <div class="aksi-baris">
                                        <!-- Tombol Ubah: Kirim data via data-attribute untuk modal -->
                                        <button type="button" class="tombol tombol-kecil tombol-ubah"
                                                data-aksi="ubah"
                                                data-id="<?= (int)$ad['id_pengguna'] ?>"
                                                data-username="<?= htmlspecialchars($ad['username']) ?>"
                                                data-nama="<?= htmlspecialchars($ad['nama']) ?>"
                                                data-peran="<?= htmlspecialchars($ad['peran']) ?>">
                                            <?= ikon('ubah', 15) ?> Ubah
                                        </button>

                                        <!-- Tombol Nonaktifkan / Aktifkan -->
                                        <?php if (!$adalahSaya): ?>
                                            <form method="POST" action="index.php?page=admin&aksi=ubahstatus" style="display:inline;">
                                                <input type="hidden" name="id_pengguna" value="<?= (int)$ad['id_pengguna'] ?>">
                                                <input type="hidden" name="aktif" value="<?= (isset($ad['aktif']) && $ad['aktif']) ? '0' : '1' ?>">
                                                <button type="submit" class="tombol tombol-kecil <?= (isset($ad['aktif']) && $ad['aktif']) ? 'tombol-garis' : 'tombol-selesai' ?>">
                                                    <?= (isset($ad['aktif']) && $ad['aktif']) ? 'Nonaktifkan' : 'Aktifkan' ?>
                                                </button>
                                            </form>
                                        <?php endif; ?>

                                        <!-- Tombol Hapus -->
                                        <?php if (!$adalahSaya): ?>
                                            <form method="POST" action="index.php?page=admin&aksi=proseshapus"
                                                  data-judul-konfirmasi="Hapus admin ini?"
                                                  data-konfirmasi="Admin <?= htmlspecialchars($ad['username']) ?> akan dihapus permanen."
                                                  data-tombol-konfirmasi="Ya, hapus" style="display:inline;">
                                                <input type="hidden" name="id_pengguna" value="<?= (int)$ad['id_pengguna'] ?>">
                                                <button type="submit" class="tombol tombol-kecil tombol-hapus">
                                                    <?= ikon('hapus', 15) ?> Hapus
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL FORM (Tambah / Ubah) -->
    <dialog id="modal-admin" class="konfirmasi" style="width: min(500px, calc(100vw - 32px));">
        <form method="POST" id="form-admin" action="index.php?page=admin&aksi=simpan">
            <div class="konfirmasi-isi">
                <h2 id="modal-judul">Tambah admin</h2>
                <input type="hidden" name="id_pengguna" id="modal-id" value="">
                
                <div class="form-grid" style="grid-template-columns: 1fr; margin-top: 16px;">
                    <div class="bidang">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" maxlength="50" placeholder="Contoh: budi" required>
                    </div>

                    <div class="bidang">
                        <label for="nama">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" maxlength="100" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="bidang">
                        <label for="peran">Peran</label>
                        <select id="peran" name="peran">
                            <option value="admin">Admin Biasa</option>
                            <option value="utama">Admin Utama</option>
                        </select>
                    </div>

                    <div class="bidang">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="8" placeholder="Minimal 8 karakter" required>
                        <p class="bantuan" id="modal-info-pass" style="display:none;">Biarkan kosong jika tidak ingin mengubah password.</p>
                    </div>
                </div>
            </div>
            <div class="konfirmasi-aksi">
                <button type="button" class="tombol tombol-garis" id="tombol-tutup-modal">Batal</button>
                <button type="submit" class="tombol tombol-utama" id="modal-tombol-simpan">Simpan</button>
            </div>
        </form>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('modal-admin');
            var form = document.getElementById('form-admin');
            var judul = document.getElementById('modal-judul');
            var inputId = document.getElementById('modal-id');
            var inputPass = document.getElementById('password');
            var infoPass = document.getElementById('modal-info-pass');
            var btnSimpan = document.getElementById('modal-tombol-simpan');

            // Buka Modal Tambah
            document.getElementById('tombol-buka-tambah').addEventListener('click', function() {
                form.reset();
                form.action = 'index.php?page=admin&aksi=simpan';
                judul.textContent = 'Tambah admin baru';
                btnSimpan.textContent = 'Tambah admin';
                inputId.value = '';
                inputPass.required = true;
                inputPass.placeholder = 'Minimal 8 karakter';
                infoPass.style.display = 'none';
                modal.showModal();
                document.getElementById('username').focus();
            });

            // Buka Modal Ubah
            document.querySelectorAll('[data-aksi="ubah"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var data = this.dataset;
                    form.reset();
                    form.action = 'index.php?page=admin&aksi=update';
                    judul.textContent = 'Ubah data admin';
                    btnSimpan.textContent = 'Simpan perubahan';
                    
                    inputId.value = data.id;
                    document.getElementById('username').value = data.username;
                    document.getElementById('nama').value = data.nama;
                    document.getElementById('peran').value = data.peran;
                    
                    // Saat ubah, password opsional
                    inputPass.required = false;
                    inputPass.placeholder = 'Kosongkan jika tidak diubah';
                    infoPass.style.display = 'block';
                    
                    modal.showModal();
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
<?php
$menuAktif = $menuAktif ?? '';

$daftarMenu = [
    'index'  => 'Lihat data',
    'tambah' => 'Tambah data',
    'ubah'   => 'Ubah data',
    'hapus'  => 'Hapus data',
];
?>
<nav>
    <a href="index.php">Beranda</a>
    <?php foreach ($daftarMenu as $aksiMenu => $label): ?>
        <a href="index.php?page=peralatan&aksi=<?= $aksiMenu ?>"<?= $menuAktif === $aksiMenu ? ' class="aktif"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($pesan !== null): ?>
    <div class="pesan pesan-<?= $pesan['tipe'] === 'sukses' ? 'sukses' : 'error' ?>">
        <?= htmlspecialchars($pesan['isi']) ?>
    </div>
<?php endif; ?>
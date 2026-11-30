<?php
$menuAktif = 'ubah';
$sedangEdit = $alatEdit !== null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Peralatan</title>
    <link rel="stylesheet" href="ui/peralatan.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>

    <h1>Ubah Data Peralatan</h1>

    <?php if ($sedangEdit): ?>
        <form method="POST" action="index.php?page=peralatan&aksi=update" id="form-alat">
            <input type="hidden" name="id_alat" value="<?= (int)$alatEdit['id_alat'] ?>">

            <label for="nama_alat">Nama alat</label>
            <input type="text" id="nama_alat" name="nama_alat" maxlength="100" required
                   value="<?= htmlspecialchars($alatEdit['nama_alat']) ?>">

            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" maxlength="50" required
                   value="<?= htmlspecialchars($alatEdit['kategori']) ?>">

            <label for="stok_total">Stok total</label>
            <input type="number" id="stok_total" name="stok_total" min="0" step="1" required
                   value="<?= (int)$alatEdit['stok_total'] ?>">

            <label for="harga_per_hari">Harga sewa per hari (Rp)</label>
            <input type="number" id="harga_per_hari" name="harga_per_hari" min="0" step="1000" required
                   value="<?= htmlspecialchars((string)$alatEdit['harga_per_hari']) ?>">

            <button type="submit">Simpan Perubahan</button>
            <a href="index.php?page=peralatan&aksi=ubah">Batal</a>
        </form>
    <?php endif; ?>

    <form method="GET" action="index.php" id="form-cari">
        <input type="hidden" name="page" value="peralatan">
        <input type="hidden" name="aksi" value="ubah">
        <input type="text" name="cari" placeholder="Cari nama alat" value="<?= htmlspecialchars($kata) ?>">
        <button type="submit">Cari</button>
        <?php if ($kata !== ''): ?>
            <a href="index.php?page=peralatan&aksi=ubah">Reset</a>
        <?php endif; ?>
    </form>

    <table id="tabel-alat">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok (tersedia / total)</th>
                <th>Harga / hari</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarAlat)): ?>
                <tr><td colspan="6">Alat tidak ditemukan.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarAlat as $i => $a): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($a['nama_alat']) ?></td>
                    <td><?= htmlspecialchars($a['kategori']) ?></td>
                    <td><?= (int)$a['stok_tersedia'] ?> / <?= (int)$a['stok_total'] ?></td>
                    <td>Rp <?= number_format((float)$a['harga_per_hari'], 0, ',', '.') ?></td>
                    <td>
                        <a href="index.php?page=peralatan&aksi=ubah&id=<?= (int)$a['id_alat'] ?>&cari=<?= urlencode($kata) ?>">Ubah</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="ui/peralatan.js"></script>
</body>
</html>
<?php $menuAktif = 'hapus'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data Peralatan</title>
    <link rel="stylesheet" href="ui/peralatan.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>

    <h1>Hapus Data Peralatan</h1>

    <form method="GET" action="index.php" id="form-cari">
        <input type="hidden" name="page" value="peralatan">
        <input type="hidden" name="aksi" value="hapus">
        <input type="text" name="cari" placeholder="Cari nama alat" value="<?= htmlspecialchars($kata) ?>">
        <button type="submit">Cari</button>
        <?php if ($kata !== ''): ?>
            <a href="index.php?page=peralatan&aksi=hapus">Reset</a>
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
                        <form method="POST" action="index.php?page=peralatan&aksi=proseshapus" class="form-hapus">
                            <input type="hidden" name="id_alat" value="<?= (int)$a['id_alat'] ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="ui/peralatan.js"></script>
</body>
</html>
<?php $menuAktif = 'index'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Data Peralatan</title>
    <link rel="stylesheet" href="ui/peralatan.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>

    <h1>Lihat Data Peralatan</h1>

    <table id="tabel-alat">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok (tersedia / total)</th>
                <th>Harga / hari</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarAlat)): ?>
                <tr><td colspan="5">Belum ada data alat.</td></tr>
            <?php endif; ?>

            <?php foreach ($daftarAlat as $i => $a): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($a['nama_alat']) ?></td>
                    <td><?= htmlspecialchars($a['kategori']) ?></td>
                    <td><?= (int)$a['stok_tersedia'] ?> / <?= (int)$a['stok_total'] ?></td>
                    <td>Rp <?= number_format((float)$a['harga_per_hari'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script src="ui/peralatan.js"></script>
</body>
</html>
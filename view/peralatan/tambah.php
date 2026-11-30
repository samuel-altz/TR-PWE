<?php $menuAktif = 'tambah'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Peralatan</title>
    <link rel="stylesheet" href="ui/peralatan.css">
</head>
<body>
    <?php require __DIR__ . '/menu.php'; ?>

    <h1>Tambah Data Peralatan</h1>

    <form method="POST" action="index.php?page=peralatan&aksi=simpan" id="form-alat">
        <label for="nama_alat">Nama alat</label>
        <input type="text" id="nama_alat" name="nama_alat" maxlength="100" required>

        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" maxlength="50" required>

        <label for="stok_total">Stok total</label>
        <input type="number" id="stok_total" name="stok_total" min="0" step="1" required>

        <label for="harga_per_hari">Harga sewa per hari (Rp)</label>
        <input type="number" id="harga_per_hari" name="harga_per_hari" min="0" step="1000" required>

        <button type="submit">Tambah</button>
    </form>

    <script src="ui/peralatan.js"></script>
</body>
</html>
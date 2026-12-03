<?php
$daftarTransaksi = $daftarTransaksi ?? [];
$daftarPenyewa   = $daftarPenyewa ?? [];
$daftarAlat      = $daftarAlat ?? [];
$dataEdit        = $dataEdit ?? null;
$pesan           = $pesan ?? null;

$base = 'index.php?page=transaksi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Transaksi</title>
    <!-- Hapus 3 baris CDN ini kalau tim sudah punya layout/CSS sendiri -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="bg-light">

<div class="container-fluid py-4">

    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
        <i class="bi bi-arrow-left"></i> Beranda
    </a>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Transaksi</h3>
            <p class="text-muted mb-0">Kelola data transaksi penyewaan.</p>
        </div>

        <button class="btn btn-primary" onclick="bukaForm()">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </button>
    </div>

    <?php if ($pesan !== null): ?>
        <div class="alert alert-<?= $pesan['tipe'] === 'sukses' ? 'success' : 'danger' ?> alert-dismissible fade show">
            <?= htmlspecialchars($pesan['isi']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="card shadow-sm mb-4" id="formCard"
        style="<?= $dataEdit ? 'display:block;' : 'display:none;' ?>">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <?= $dataEdit ? 'Ubah Transaksi' : 'Tambah Transaksi' ?>
            </h5>
        </div>

        <div class="card-body">
            <form method="POST"
                action="<?= $base ?>&aksi=<?= $dataEdit ? 'update' : 'simpan' ?>"
                id="formTransaksi">

                <?php if ($dataEdit): ?>
                    <input type="hidden" name="id_transaksi"
                        value="<?= (int)$dataEdit['id_transaksi'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penyewa</label>
                    <select name="id_penyewa" class="form-select" required>
                        <option value="">-- Pilih Penyewa --</option>
                        <?php foreach ($daftarPenyewa as $p): ?>
                            <option value="<?= (int)$p['id_penyewa'] ?>"
                                <?= ($dataEdit && $dataEdit['id_penyewa'] == $p['id_penyewa']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if ($dataEdit): ?>
                
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Peralatan</label>
                            <input type="text" class="form-control" disabled
                                value="<?= htmlspecialchars($dataEdit['nama_alat']) ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="text" class="form-control" disabled
                                value="<?= (int)$dataEdit['jumlah'] ?>">
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Peralatan</label>
                            <select name="id_alat" class="form-select" required>
                                <option value="">-- Pilih Peralatan --</option>
                                <?php foreach ($daftarAlat as $a): ?>
                                    <option value="<?= (int)$a['id_alat'] ?>">
                                        <?= htmlspecialchars($a['nama_alat']) ?>
                                        (stok: <?= (int)$a['stok_tersedia'] ?>,
                                        Rp <?= number_format($a['harga_per_hari'], 0, ',', '.') ?>/hari)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Jumlah</label>
                            <input type="number" name="jumlah" min="1" value="1"
                                class="form-control" required>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Sewa</label>
                        <input type="date" name="tgl_sewa" id="tanggalSewa"
                            class="form-control"
                            value="<?= htmlspecialchars($dataEdit['tgl_sewa'] ?? date('Y-m-d')) ?>"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali (Rencana)</label>
                        <input type="date" name="tgl_kembali_rencana" id="tanggalKembali"
                            class="form-control"
                            value="<?= htmlspecialchars($dataEdit['tgl_kembali_rencana'] ?? '') ?>"
                            required>
                    </div>
                </div>

                <p class="text-muted small">
                    Total biaya dihitung otomatis (hari x harga x jumlah). Status awal: disewa.
                </p>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Transaksi' ?>
                    </button>
                    <a href="<?= $base ?>" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Daftar Transaksi</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="4%">No</th>
                            <th>ID</th>
                            <th>Penyewa</th>
                            <th>Peralatan</th>
                            <th>Jml</th>
                            <th>Tgl Sewa</th>
                            <th>Kembali (Rencana)</th>
                            <th>Kembali (Aktual)</th>
                            <th>Total</th>
                            <th>Denda</th>
                            <th>Status</th>
                            <th width="14%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($daftarTransaksi)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($daftarTransaksi as $t): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>TRX-<?= str_pad($t['id_transaksi'], 3, '0', STR_PAD_LEFT) ?></td>
                                    <td><?= htmlspecialchars($t['nama_penyewa']) ?></td>
                                    <td><?= htmlspecialchars($t['nama_alat']) ?></td>
                                    <td><?= (int)$t['jumlah'] ?></td>
                                    <td><?= htmlspecialchars($t['tgl_sewa']) ?></td>
                                    <td><?= htmlspecialchars($t['tgl_kembali_rencana']) ?></td>
                                    <td><?= htmlspecialchars($t['tgl_kembali_aktual'] ?? '-') ?></td>
                                    <td>Rp <?= number_format($t['total_biaya'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($t['denda'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge <?= $t['status'] === 'dikembalikan' ? 'bg-success' : 'bg-primary' ?>">
                                            <?= htmlspecialchars(ucfirst($t['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">

                                            <?php if ($t['status'] === 'disewa'): ?>
                                                <a href="<?= $base ?>&aksi=ubah&id=<?= (int)$t['id_transaksi'] ?>"
                                                    class="btn btn-warning btn-sm" title="Ubah">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form method="POST" action="<?= $base ?>&aksi=kembalikan"
                                                    onsubmit="return confirm('Tandai barang sudah dikembalikan hari ini?')">
                                                    <input type="hidden" name="id_transaksi" value="<?= (int)$t['id_transaksi'] ?>">
                                                    <button class="btn btn-success btn-sm" title="Kembalikan">
                                                        <i class="bi bi-box-arrow-in-down"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <form method="POST" action="<?= $base ?>&aksi=proseshapus"
                                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                <input type="hidden" name="id_transaksi" value="<?= (int)$t['id_transaksi'] ?>">
                                                <button class="btn btn-danger btn-sm" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function bukaForm() {
        const kartu = document.getElementById('formCard');
        kartu.style.display = 'block';
        kartu.scrollIntoView({ behavior: 'smooth' });
    }
    
    const tglSewa = document.getElementById('tanggalSewa');
    const tglKembali = document.getElementById('tanggalKembali');
    if (tglSewa && tglKembali) {
        const sinkron = () => { tglKembali.min = tglSewa.value; };
        tglSewa.addEventListener('change', sinkron);
        sinkron();
    }
</script>

</body>
</html>

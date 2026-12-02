<?php
$daftarTransaksi = $daftarTransaksi ?? [];
$dataEdit = $dataEdit ?? null;
$pesanError = $pesanError ?? '';
?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Transaksi</h3>
            <p class="text-muted mb-0">
                Kelola data transaksi penyewaan.
            </p>
        </div>

        <button class="btn btn-primary" onclick="bukaForm()">
            <i class="bi bi-plus-lg"></i> Tambah Transaksi
        </button>
    </div>


    <?php if (!empty($pesanError)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($pesanError) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4" id="formCard"
        style="<?= $dataEdit ? 'display:block;' : 'display:none;' ?>">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold" id="formTitle">
                <?= $dataEdit ? 'Edit Transaksi' : 'Tambah Transaksi' ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="POST" action="transaksi.php" id="formTransaksi">

                <input type="hidden" name="aksi"
                    value="<?= $dataEdit ? 'edit' : 'tambah' ?>">

                <?php if ($dataEdit): ?>
                    <input type="hidden" name="id_transaksi"
                        value="<?= htmlspecialchars($dataEdit['id_transaksi']) ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Penyewa</label>

                    <select name="id_penyewa" id="penyewa"
                        class="form-select" required>

                        <option value="">-- Pilih Penyewa --</option>

                        <?php foreach ($daftarPenyewa as $penyewa): ?>
                            <option value="<?= $penyewa['id_penyewa'] ?>"
                                <?= ($dataEdit && $dataEdit['id_penyewa'] == $penyewa['id_penyewa']) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($penyewa['nama']) ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Sewa
                        </label>

                        <input type="date" name="tanggal_sewa"
                            id="tanggalSewa" class="form-control"
                            value="<?= htmlspecialchars($dataEdit['tanggal_sewa'] ?? '') ?>"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Kembali
                        </label>

                        <input type="date" name="tanggal_kembali"
                            id="tanggalKembali" class="form-control"
                            value="<?= htmlspecialchars($dataEdit['tanggal_kembali'] ?? '') ?>"
                            required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Transaksi</label>

                    <select name="status" id="status"
                        class="form-select" required>

                        <option value="">-- Pilih Status --</option>

                        <?php
                        $statusList = ['Berlangsung', 'Selesai', 'Dibatalkan'];

                        foreach ($statusList as $status):
                        ?>
                            <option value="<?= $status ?>"
                                <?= ($dataEdit && $dataEdit['status'] == $status) ? 'selected' : '' ?>>

                                <?= $status ?>

                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <?= $dataEdit ? 'Simpan Perubahan' : 'Tambah Transaksi' ?>
                    </button>

                    <a href="transaksi.php" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Daftar Transaksi</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>ID Transaksi</th>
                            <th>Nama Penyewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarTransaksi)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftarTransaksi as $transaksi): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        TRX-<?= str_pad($transaksi['id_transaksi'], 3, '0', STR_PAD_LEFT) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($transaksi['nama_penyewa']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($transaksi['tanggal_sewa']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($transaksi['tanggal_kembali']) ?>
                                    </td>

                                    <td>
                                        <?php
                                        $badge = 'bg-primary';

                                        if ($transaksi['status'] == 'Selesai') {
                                            $badge = 'bg-success';
                                        } elseif ($transaksi['status'] == 'Dibatalkan') {
                                            $badge = 'bg-danger';
                                        }
                                        ?>

                                        <span class="badge <?= $badge ?>">
                                            <?= htmlspecialchars($transaksi['status']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">

                                            <a href="transaksi.php?edit=<?= $transaksi['id_transaksi'] ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <a href="transaksi.php?hapus=<?= $transaksi['id_transaksi'] ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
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

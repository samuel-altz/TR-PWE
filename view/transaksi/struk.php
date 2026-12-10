<?php
require_once __DIR__ . '/../layout/ikon.php';

if (!function_exists('tglIndo')) {
    function tglIndo(?string $tgl, bool $denganTahun = true): string
    {
        if (!$tgl) return '-';
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $d = DateTime::createFromFormat('Y-m-d', $tgl);
        if (!$d) return $tgl;
        return (int)$d->format('j') . ' ' . $bulan[(int)$d->format('n')] . ($denganTahun ? ' ' . $d->format('Y') : '');
    }
}
$rp      = fn($n) => 'Rp ' . number_format((float)$n, 0, ',', '.');
$kode    = 'TRX-' . str_pad($t['id_transaksi'], 3, '0', STR_PAD_LEFT);
$selesai = $t['status'] === 'dikembalikan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk <?= htmlspecialchars($kode) ?></title>
    <link rel="stylesheet" href="ui/struk.css">
</head>
<body>
    <div class="bilah-layar">
        <button type="button" onclick="window.print()"><?= ikon('struk', 16) ?> Cetak</button>
        <a href="index.php?page=transaksi">Kembali</a>
    </div>

    <main class="struk">
        <header class="struk-kepala">
            <h1>SEWA ALAT CAMPING</h1>
            <p>Struk Penyewaan</p>
        </header>

        <hr>
        <dl class="baris-info">
            <div><dt>No.</dt><dd><?= htmlspecialchars($kode) ?></dd></div>
            <div><dt>Cetak</dt><dd><?= date('d/m/Y H:i') ?></dd></div>
            <div><dt>Kasir</dt><dd><?= htmlspecialchars($kasir) ?></dd></div>
            <div><dt>Penyewa</dt><dd><?= htmlspecialchars($t['nama_penyewa']) ?></dd></div>
            <div><dt>Telp</dt><dd><?= htmlspecialchars($t['no_telp']) ?></dd></div>
        </dl>

        <hr>
        <div class="item">
            <strong><?= htmlspecialchars($t['nama_alat']) ?></strong>
            <div class="baris">
                <span><?= (int)$t['jumlah'] ?> unit x <?= (int)$t['hari'] ?> hari x <?= $rp($t['harga_per_hari']) ?></span>
                <span><?= $rp($t['total_biaya']) ?></span>
            </div>
        </div>

        <hr>
        <dl class="baris-info">
            <div><dt>Tgl sewa</dt><dd><?= tglIndo($t['tgl_sewa']) ?></dd></div>
            <div><dt>Kembali (rencana)</dt><dd><?= tglIndo($t['tgl_kembali_rencana']) ?></dd></div>
            <?php if ($selesai): ?>
                <div><dt>Dikembalikan</dt><dd><?= tglIndo($t['tgl_kembali_aktual']) ?></dd></div>
            <?php endif; ?>
        </dl>

        <hr>
        <div class="baris"><span>Subtotal</span><span><?= $rp($t['total_biaya']) ?></span></div>
        <?php if ((float)$t['denda'] > 0): ?>
            <div class="baris"><span>Denda keterlambatan</span><span><?= $rp($t['denda']) ?></span></div>
        <?php endif; ?>
        <div class="baris total"><span>TOTAL</span><span><?= $rp($t['total_bayar']) ?></span></div>

        <hr>
        <p class="status">Status: <strong><?= $selesai ? 'SUDAH DIKEMBALIKAN' : 'SEDANG DISEWA' ?></strong></p>
        <?php if (!$selesai): ?>
            <p class="catatan">Keterlambatan dikenai denda <?= (int)TransaksiModel::DENDA_PERSEN_PER_HARI ?>% dari harga sewa per hari. Total di atas belum termasuk denda.</p>
        <?php endif; ?>

        <p class="terima-kasih">Terima kasih &amp; selamat berkemah!</p>
    </main>
</body>
</html>
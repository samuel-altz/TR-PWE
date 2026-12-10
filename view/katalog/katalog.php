<?php
$judul    = 'Katalog';
$cssModul = 'katalog';
$alat = [];
try {
    $alat = getKoneksi()->query(
        "SELECT id_alat, nama_alat, kategori, stok_total, stok_tersedia, harga_per_hari
         FROM peralatan ORDER BY id_alat"
    )->fetchAll();
} catch (Throwable $e) { }
$nomorWa = '085227308090';
$sudahMasuk = !empty($_SESSION['pengguna']);
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body class="halaman-katalog">
<header class="kt-atas">
    <div class="kt-isi">
        <a class="kt-merek" href="#atas">SEWA ALAT CAMPING</a>
        <nav class="kt-menu">
            <a href="#katalog">Katalog</a>
            <a href="#cara">Cara Sewa</a>
            <button type="button" id="buka-daftar" class="kt-daftar-btn">Daftar Sewa <b id="jml-daftar">0</b></button>
            <a class="tombol tombol-utama" href="<?= $sudahMasuk ? 'index.php?page=beranda' : 'index.php?page=auth' ?>">
                <?= $sudahMasuk ? 'Dashboard' : 'Masuk' ?>
            </a>
        </nav>
    </div>
</header>

<main id="atas">
    <section class="kt-hero">
        <div class="kt-hero-isi">
            <p class="kt-mata">Rental peralatan outdoor · Salatiga</p>
            <h1>Naik gunung, tinggal bawa badan.</h1>
            <p>Tenda, sleeping bag, kompor, sampai headlamp. Cek stok dan harga per hari di sini, sewa tanpa beli.</p>
            <a class="tombol tombol-terang" href="#katalog">Lihat peralatan</a>
        </div>
    </section>

    <section id="katalog" class="kt-bagian">
        <div class="kt-kepala">
            <div>
                <p class="kt-mata kt-gelap">Katalog</p>
                <h2>Semua Peralatan</h2>
            </div>
            <input type="search" id="cari" placeholder="Cari tenda, kompor…" aria-label="Cari alat">
        </div>
        <div class="kt-tab" id="tab" role="tablist"></div>
        <div class="kt-grid" id="grid"></div>
        <p class="kt-kosong" id="kosong" hidden>Tidak ada alat yang cocok.</p>
    </section>

    <section id="cara" class="kt-bagian kt-cara">
        <h2>Cara Sewa</h2>
        <ol>
            <li><b>Pilih alat</b><span>Tambahkan ke daftar sewa dan atur jumlah hari untuk lihat perkiraan biaya.</span></li>
            <li><b>Datang &amp; isi data</b><span>Bawa kartu identitas, admin mencatat transaksi di aplikasi.</span></li>
            <li><b>Kembalikan tepat waktu</b><span>Telat dari tanggal rencana kena denda, jadi cek jadwalnya.</span></li>
        </ol>
    </section>
</main>

<footer class="kt-kaki">Sewa Alat Camping</footer>  

<dialog id="detail" class="kt-modal"></dialog>
<aside id="laci" class="kt-laci" aria-hidden="true">
    <div class="kt-laci-kepala"><h3>Daftar Sewa</h3><button type="button" id="tutup-laci" aria-label="Tutup">✕</button></div>
    <div id="laci-isi"></div>
    <div class="kt-laci-kaki">
        <label>Lama sewa (hari) <input type="number" id="hari" min="1" value="1"></label>
        <p>Perkiraan: <b id="total">Rp 0</b></p>
        <a id="kirim-wa" class="tombol tombol-utama tombol-penuh" href="#" target="_blank" rel="noopener">Pesan lewat WhatsApp</a>
    </div>
</aside>

<script>const ALAT = <?= json_encode($alat, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script>const NOMOR_WA = <?= json_encode($nomorWa) ?>;</script>
<script src="ui/katalog.js"></script>
</body>
</html>

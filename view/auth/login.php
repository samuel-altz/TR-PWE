<?php
$judul    = 'Masuk';
$cssModul = 'login';
require_once __DIR__ . '/../layout/ikon.php';
?>
<?php require __DIR__ . '/../layout/head.php'; ?>
<body class="halaman-login">
    <main class="login" id="isi">
        <aside class="login-samping" aria-hidden="true">
            <div class="login-merek">
                <!-- Logo SVG sudah dihapus -->
                <span>SEWA ALAT CAMPING</span>
            </div>
            <p>Stok alat, penyewa, dan jadwal kembali dalam satu tempat.</p>
        </aside>

        <section class="login-form">
            <div class="login-kotak">
                <h1>Masuk</h1>
                <p class="redup">Gunakan akun admin untuk membuka aplikasi.</p>

                <?php require __DIR__ . '/../layout/pesan.php'; ?>

                <form method="POST" action="index.php?page=auth&aksi=masuk">
                    <div class="bidang">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required autofocus
                               autocomplete="username" value="<?= htmlspecialchars($usernameLama) ?>">
                    </div>

                    <div class="bidang">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <label class="lihat-sandi"><input type="checkbox" id="lihat-sandi"> Tampilkan password</label>
                    </div>

                    <button type="submit" class="tombol tombol-utama tombol-penuh">Masuk</button>
                </form>
            </div>
        </section>
    </main>

    <script src="ui/login.js"></script>
</body>
</html>
<?php
require_once __DIR__ . '/ikon.php';
if (!empty($pesan)):
    $sukses = ($pesan['tipe'] ?? '') === 'sukses';
?>
    <div class="pesan <?= $sukses ? 'pesan-sukses' : 'pesan-error' ?>" role="<?= $sukses ? 'status' : 'alert' ?>">
        <?= ikon($sukses ? 'cek' : 'awas', 18) ?>
        <span><?= htmlspecialchars($pesan['isi']) ?></span>
        <button type="button" class="pesan-tutup" aria-label="Tutup pesan"><?= ikon('tutup', 16) ?></button>
    </div>
<?php endif; ?>

<?php
$judul    = $judul ?? 'Sewa Alat Camping';
$cssModul = $cssModul ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> | Sewa Alat Camping</title>
    <script src="https://unpkg.com/htmx.org@2.0.4"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto+Condensed:wght@700&display=swap">
    
    <link rel="stylesheet" href="ui/tema.css">
    <?php if ($cssModul !== ''): ?>
        <link rel="stylesheet" href="ui/<?= htmlspecialchars($cssModul) ?>.css">
    <?php endif; ?>
    <script src="ui/tema.js" defer></script>
</head>
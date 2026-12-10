<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Sistem Buku'; ?></title>
</head>
<body>
    <h1>Pemrograman Web II - Modul Buku</h1>
    <nav>
        <a href="<?= base_url('buku/home'); ?>">Home</a> |
        <a href="<?= base_url('buku'); ?>">Data Buku</a> |
        <a href="<?= base_url('buku/tentang'); ?>">Tentang</a> |
        <a href="<?= base_url('logout'); ?>" style="color: red;">Logout</a>
    </nav>
    <hr>

    <!-- Content Khusus Buku -->
    <?= $this->renderSection('content') ?>

    <hr>
    <p>&copy; 2026 Modul Buku</p>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Aplikasi CI4' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { background: #f4f4f4; padding: 10px; margin-bottom: 20px; }
        nav a { margin-right: 15px; text-decoration: none; color: #333; font-weight: bold; }
        nav a:hover { color: #007bff; }
        footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #ccc; font-size: 14px; color: #666; }
    </style>
</head>
<body>

    <!-- Header & Navbar -->
    <h2>Pemrograman Web II</h2>
   <nav>
    <?php if(session()->get('level') == 'buku'): ?>
        <!-- KHUSUS AKUN BUKU -->
        <a href="<?= base_url('buku/home'); ?>">Home</a>
        <a href="<?= base_url('buku'); ?>">Buku</a>
        <a href="<?= base_url('buku/tentang'); ?>">Tentang</a>

    <?php elseif(session()->get('level') == 'mahasiswa'): ?>
        <!-- KHUSUS AKUN MAHASISWA -->
        <a href="<?= base_url('/'); ?>">Home</a>
        <a href="<?= base_url('mahasiswa'); ?>">Mahasiswa</a>
        <a href="<?= base_url('tentang'); ?>">Tentang</a>

    <?php else: ?>
        <!-- ADMIN / LEVEL LAINNYA -->
        <a href="<?= base_url('/'); ?>">Home</a>
        <a href="<?= base_url('mahasiswa'); ?>">Mahasiswa</a>
        <a href="<?= base_url('buku'); ?>">Buku</a>
        <a href="<?= base_url('tentang'); ?>">Tentang</a>
    <?php endif; ?>
    <?php if (session()->get('isLoggedIn')): ?>
        <span style="margin-left: 15px; color: #333;">Halo, <b><?= session()->get('nama'); ?></b></span>
        <a href="<?= base_url('logout') ?>" style="color: red; margin-left: 10px;">Logout</a>
    <?php else: ?>
        <a href="<?= base_url('login') ?>">Login</a>
        <a href="<?= base_url('register') ?>">Registrasi</a>
    <?php endif; ?>
</nav>
    <!-- Area Content Dinamis -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Pemrograman Web II - CodeIgniter 4</p>
    </footer>

</body>
</html>
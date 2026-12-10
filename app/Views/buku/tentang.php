<?= $this->extend('layout/template_buku') ?>

<?= $this->section('content') ?>
    <div style="
        background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('<?= base_url('uploads/background.jpg') ?>');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 75vh;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        padding: 20px;
    ">
        <div>
            <h2 class="display-5 fw-bold mb-3">Tentang Aplikasi Buku</h2>
            <p class="lead" style="max-width: 600px; margin: 0 auto;">
                Aplikasi ini digunakan untuk mengelola data buku perpustakaan secara terstruktur dan terisolasi.
            </p>
        </div>
    </div>
<?= $this->endSection() ?>
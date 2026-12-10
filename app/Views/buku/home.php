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
            <h1 class="display-5 fw-bold">Selamat Datang di Halaman Home Buku</h1>
            <p class="lead mt-3">Ini adalah halaman utama khusus untuk pengelola atau pengguna dengan level buku.</p>
            
            <a href="<?= base_url('buku') ?>" class="btn btn-light btn-lg mt-3 fw-bold">Lihat Daftar Buku</a>
        </div>
    </div>
<?= $this->endSection() ?>
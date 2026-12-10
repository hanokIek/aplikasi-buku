<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
    <h1>Tentang Saya</h1>
    <p><strong>Nama Mahasiswa:</strong> <?= $nama ?></p>
    <p><strong>NIM:</strong> <?= $nim ?></p>
    <p><strong>Program Studi:</strong> <?= $prodi ?></p>
    <p><strong>Semester:</strong> <?= $semester ?></p>
    <p><strong>Mata Kuliah:</strong> <?= $mata_kuliah ?></p>
<?= $this->endSection() ?>
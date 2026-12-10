<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
    <h1>Data Dosen</h1>
    <p><strong>Nama Dosen:</strong> <?= $nama_dosen ?></p>
    <p><strong>Mata Kuliah:</strong> <?= $mata_kuliah ?></p>
<?= $this->endSection() ?>
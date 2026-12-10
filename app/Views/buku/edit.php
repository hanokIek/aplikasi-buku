<?= $this->extend('layout/template_buku') ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h2><?= $title; ?></h2>
    
   <form action="<?= base_url('buku/update/' . $buku['id']); ?>" method="post">
        <?= csrf_field(); ?>
        
        <div class="mb-3">
            <label class="form-label">Kode Buku</label>
            <input type="text" class="form-control" name="kode_buku" value="<?= $buku['kode_buku']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" class="form-control" name="judul_buku" value="<?= $buku['judul_buku']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pengarang</label>
            <input type="text" class="form-control" name="pengarang" value="<?= $buku['pengarang']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" class="form-control" name="penerbit" value="<?= $buku['penerbit']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" class="form-control" name="tahun_terbit" value="<?= $buku['tahun_terbit']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" class="form-control" name="jumlah" value="<?= $buku['jumlah']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <input type="text" class="form-control" name="keterangan" value="<?= $buku['keterangan']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/buku" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->endSection(); ?>
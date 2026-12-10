<?= $this->extend('layout/template_buku') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2>Data Buku</h2>
    <hr>

    <div class="row mb-3">
        <div class="col-md-6">
            <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary">Tambah Buku</a>
        </div>
        <div class="col-md-6">
            <form action="" method="get">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Cari judul, kode, atau pengarang..." name="keyword" value="<?= $keyword ?? '' ?>">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    <?php if (!empty($keyword)) : ?>
                        <a href="<?= base_url('buku') ?>" class="btn btn-outline-danger">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sampul</th> 
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Ditambahkan Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($buku)) : ?>
                    <tr>
                        <td colspan="9" class="text-center">Data buku tidak ditemukan.</td>
                    </tr>
                <?php else : ?>
                    <?php 
                    $page = isset($_GET['page_buku']) ? $_GET['page_buku'] : 1;
                    $no = 1 + (10 * ($page - 1)); 
                    ?>
                    <?php foreach ($buku as $b) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            
                            <td class="text-center">
                                <?php if (!empty($b['foto'])) : ?>
                                    <img src="<?= base_url('uploads/buku/' . $b['foto']) ?>" alt="Sampul Buku" width="50" height="70" class="img-thumbnail" style="object-fit: cover;">
                                <?php else : ?>
                                    <span class="text-muted small">Tidak ada foto</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($b['kode_buku']); ?></td>
                            <td><?= esc($b['judul_buku']); ?></td>
                            <td><?= esc($b['pengarang']); ?></td>
                            <td><?= esc($b['penerbit']); ?></td>
                            <td><?= esc($b['tahun_terbit']); ?></td>
                            <td><?= esc($b['nama_petugas'] ?? 'Admin/Unknown'); ?></td>
                            <td>
                                <a href="<?= base_url('buku/edit/' . $b['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="<?= base_url('buku/hapus/' . $b['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <?php if (isset($pager)) : ?>
            <?= $pager->links('buku', 'default_full') ?>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
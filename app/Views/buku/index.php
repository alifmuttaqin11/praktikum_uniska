<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="bi bi-journals"></i> Daftar Buku</h2>
        <p class="text-muted">Kelola koleksi buku perpustakaan</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>
</div>

<!-- Form Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form action="<?= base_url('buku') ?>" method="get" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="keyword" class="form-control" 
                       placeholder="Cari berdasarkan kode, judul, penulis, penerbit, atau kategori..." 
                       value="<?= esc($keyword ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
        <?php if ($keyword): ?>
            <div class="mt-2">
                <a href="<?= base_url('buku') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Reset Pencarian
                </a>
                <span class="text-muted ms-2">
                    Menampilkan hasil pencarian: <strong><?= esc($keyword) ?></strong>
                </span>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabel Buku -->
<div class="card">
    <div class="card-body">
        <?php if (empty($buku)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                <?= $keyword ? 'Tidak ada buku yang sesuai dengan pencarian.' : 'Belum ada data buku.' ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="25%">Judul</th>
                            <th width="15%">Penulis</th>
                            <th width="15%">Kategori</th>
                            <th width="8%" class="text-center">Stok</th>
                            <th width="8%" class="text-center">Tahun</th>
                            <th width="14%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($pager) {
                            $no = 1 + (10 * (($pager->getCurrentPage('buku') ?? 1) - 1));
                        }
                        ?>
                        <?php foreach ($buku as $b): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><code><?= esc($b['kode_buku']) ?></code></td>
                                <td>
                                    <strong><?= esc($b['judul']) ?></strong>
                                    <?php if (!empty($b['penerbit'])): ?>
                                        <br><small class="text-muted"><?= esc($b['penerbit']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($b['penulis']) ?></td>
                                <td>
                                    <span class="badge bg-info">
                                        <?= esc($b['nama_kategori'] ?? 'Tanpa Kategori') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $b['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                        <?= esc($b['stok']) ?>
                                    </span>
                                </td>
                                <td class="text-center"><?= esc($b['tahun'] ?? '-') ?></td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('buku/detail/' . $b['id']) ?>" 
                                           class="btn btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('buku/edit/' . $b['id']) ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('buku/hapus/' . $b['id']) ?>" 
                                           class="btn btn-danger" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($pager): ?>
                <div class="mt-3">
                    <?= $pager->links('buku', 'bootstrap_pagination') ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

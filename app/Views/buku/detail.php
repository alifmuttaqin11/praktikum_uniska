<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-book"></i> Detail Buku</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('buku') ?>">Daftar Buku</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Informasi Buku
                    </h5>
                    <div>
                        <a href="<?= base_url('buku/edit/' . $buku['id']) ?>" 
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="<?= base_url('buku/hapus/' . $buku['id']) ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kode Buku:</div>
                    <div class="col-md-8">
                        <code class="fs-5"><?= esc($buku['kode_buku']) ?></code>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Judul:</div>
                    <div class="col-md-8">
                        <h5 class="text-primary"><?= esc($buku['judul']) ?></h5>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Penulis:</div>
                    <div class="col-md-8">
                        <i class="bi bi-person"></i> <?= esc($buku['penulis']) ?>
                    </div>
                </div>

                <?php if (!empty($buku['penerbit'])): ?>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Penerbit:</div>
                    <div class="col-md-8">
                        <i class="bi bi-building"></i> <?= esc($buku['penerbit']) ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tahun Terbit:</div>
                    <div class="col-md-8">
                        <i class="bi bi-calendar"></i> 
                        <?= esc($buku['tahun'] ?? 'Tidak diketahui') ?>
                    </div>
                </div>

                <?php if (!empty($buku['isbn'])): ?>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">ISBN:</div>
                    <div class="col-md-8">
                        <i class="bi bi-upc"></i> <?= esc($buku['isbn']) ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kategori:</div>
                    <div class="col-md-8">
                        <span class="badge bg-info fs-6">
                            <i class="bi bi-tag"></i> 
                            <?= esc($buku['nama_kategori'] ?? 'Tanpa Kategori') ?>
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Stok:</div>
                    <div class="col-md-8">
                        <span class="badge <?= $buku['stok'] > 0 ? 'bg-success' : 'bg-danger' ?> fs-6">
                            <i class="bi bi-box"></i> 
                            <?= esc($buku['stok']) ?> unit
                        </span>
                        <?php if ($buku['stok'] == 0): ?>
                            <span class="text-danger ms-2">
                                <i class="bi bi-exclamation-triangle"></i> Stok habis
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($buku['deskripsi'])): ?>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Deskripsi:</div>
                    <div class="col-md-8">
                        <div class="alert alert-light">
                            <?= nl2br(esc($buku['deskripsi'])) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Ditambahkan:</div>
                    <div class="col-md-8">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> 
                            <?= date('d F Y, H:i', strtotime($buku['created_at'])) ?>
                        </small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Terakhir Diupdate:</div>
                    <div class="col-md-8">
                        <small class="text-muted">
                            <i class="bi bi-clock-history"></i> 
                            <?= date('d F Y, H:i', strtotime($buku['updated_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('buku') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

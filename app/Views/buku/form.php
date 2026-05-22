<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>
            <i class="bi bi-<?= isset($buku) ? 'pencil-square' : 'plus-circle' ?>"></i> 
            <?= isset($buku) ? 'Edit Buku' : 'Tambah Buku' ?>
        </h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('buku') ?>">Daftar Buku</a></li>
                <li class="breadcrumb-item active">
                    <?= isset($buku) ? 'Edit' : 'Tambah' ?>
                </li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text"></i> 
                    Form <?= isset($buku) ? 'Edit' : 'Tambah' ?> Buku
                </h5>
            </div>
            <div class="card-body">
                <!-- Tampilkan Error Validasi -->
                <?php if (session()->has('errors')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <h6><i class="bi bi-exclamation-triangle"></i> Terdapat kesalahan:</h6>
                        <ul class="mb-0">
                            <?php foreach (session('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= isset($buku) ? base_url('buku/update/' . $buku['id']) : base_url('buku/simpan') ?>" 
                      method="post">
                    <?= csrf_field() ?>

                    <!-- Kode Buku -->
                    <div class="mb-3">
                        <label for="kode_buku" class="form-label">
                            Kode Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= $validation->hasError('kode_buku') ? 'is-invalid' : '' ?>" 
                               id="kode_buku" 
                               name="kode_buku" 
                               value="<?= old('kode_buku', $buku['kode_buku'] ?? '') ?>"
                               placeholder="Contoh: BK-001">
                        <div class="invalid-feedback">
                            <?= $validation->getError('kode_buku') ?>
                        </div>
                        <small class="text-muted">Kode unik untuk identifikasi buku</small>
                    </div>

                    <!-- Judul -->
                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            Judul Buku <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= $validation->hasError('judul') ? 'is-invalid' : '' ?>" 
                               id="judul" 
                               name="judul" 
                               value="<?= old('judul', $buku['judul'] ?? '') ?>"
                               placeholder="Masukkan judul buku">
                        <div class="invalid-feedback">
                            <?= $validation->getError('judul') ?>
                        </div>
                    </div>

                    <!-- Penulis -->
                    <div class="mb-3">
                        <label for="penulis" class="form-label">
                            Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control <?= $validation->hasError('penulis') ? 'is-invalid' : '' ?>" 
                               id="penulis" 
                               name="penulis" 
                               value="<?= old('penulis', $buku['penulis'] ?? '') ?>"
                               placeholder="Nama penulis">
                        <div class="invalid-feedback">
                            <?= $validation->getError('penulis') ?>
                        </div>
                    </div>

                    <!-- Penerbit -->
                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" 
                               class="form-control" 
                               id="penerbit" 
                               name="penerbit" 
                               value="<?= old('penerbit', $buku['penerbit'] ?? '') ?>"
                               placeholder="Nama penerbit">
                    </div>

                    <div class="row">
                        <!-- Tahun -->
                        <div class="col-md-4 mb-3">
                            <label for="tahun" class="form-label">Tahun Terbit</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="tahun" 
                                   name="tahun" 
                                   value="<?= old('tahun', $buku['tahun'] ?? '') ?>"
                                   placeholder="<?= date('Y') ?>"
                                   min="1900" 
                                   max="<?= date('Y') + 1 ?>">
                        </div>

                        <!-- ISBN -->
                        <div class="col-md-8 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="isbn" 
                                   name="isbn" 
                                   value="<?= old('isbn', $buku['isbn'] ?? '') ?>"
                                   placeholder="978-xxx-xxx-xxx-x">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Kategori -->
                        <div class="col-md-8 mb-3">
                            <label for="kategori_id" class="form-label">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= $validation->hasError('kategori_id') ? 'is-invalid' : '' ?>" 
                                    id="kategori_id" 
                                    name="kategori_id">
                                <?php foreach ($kategori as $key => $value): ?>
                                    <option value="<?= $key ?>" 
                                        <?= old('kategori_id', $buku['kategori_id'] ?? '') == $key ? 'selected' : '' ?>>
                                        <?= esc($value) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                <?= $validation->getError('kategori_id') ?>
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="col-md-4 mb-3">
                            <label for="stok" class="form-label">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control <?= $validation->hasError('stok') ? 'is-invalid' : '' ?>" 
                                   id="stok" 
                                   name="stok" 
                                   value="<?= old('stok', $buku['stok'] ?? 0) ?>"
                                   min="0">
                            <div class="invalid-feedback">
                                <?= $validation->getError('stok') ?>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4" 
                                  placeholder="Deskripsi singkat tentang buku (opsional)"><?= old('deskripsi', $buku['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <hr>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('buku') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> 
                            <?= isset($buku) ? 'Update' : 'Simpan' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

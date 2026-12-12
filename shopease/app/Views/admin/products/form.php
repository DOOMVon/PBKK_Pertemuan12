<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 fw-bold mb-4"><?= esc($judul) ?></h1>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $pesan): ?>
                <li><?= esc($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= esc($aksi, 'attr') ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                <label class="form-label fw-semibold" for="name">Nama produk</label>
                <input class="form-control mb-3" type="text" id="name" name="name" required
                       minlength="3" maxlength="120" value="<?= esc(old('name', $produk['name'] ?? '')) ?>">

                <label class="form-label fw-semibold" for="category_id">Kategori</label>
                <select class="form-select mb-3" id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= esc($k['id']) ?>" <?= (int) old('category_id', $produk['category_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label class="form-label fw-semibold" for="description">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="5"
                          maxlength="600"><?= esc(old('description', $produk['description'] ?? '')) ?></textarea>
                <div class="form-text">Maksimum 600 karakter.</div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel mb-4">
                <label class="form-label fw-semibold" for="price">Harga satuan</label>
                <input class="form-control mb-3" type="number" id="price" name="price" required min="1"
                       value="<?= esc(old('price', $produk['price'] ?? '')) ?>">

                <label class="form-label fw-semibold" for="stock">Stok</label>
                <input class="form-control mb-3" type="number" id="stock" name="stock" required min="0"
                       value="<?= esc(old('stock', $produk['stock'] ?? 0)) ?>">

                <label class="form-label fw-semibold" for="unit">Satuan</label>
                <input class="form-control mb-3" type="text" id="unit" name="unit" required maxlength="20"
                       value="<?= esc(old('unit', $produk['unit'] ?? 'unit')) ?>">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                           <?= (int) old('is_active', $produk['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Tampilkan pada katalog</label>
                </div>
            </div>

            <div class="panel">
                <label class="form-label fw-semibold" for="image">Gambar produk</label>
                <input class="form-control mb-2" type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp">
                <div class="form-text mb-3">Kosongkan apabila tidak ingin mengubah gambar.</div>

                <?php if (! empty($produk['image'])): ?>
                    <img class="bukti" src="<?= base_url('uploads/products/' . $produk['image']) ?>" alt="Gambar <?= esc($produk['name']) ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-se-accent" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="<?= base_url('admin/produk') ?>">Batal</a>
    </div>
</form>

<?= $this->endSection() ?>

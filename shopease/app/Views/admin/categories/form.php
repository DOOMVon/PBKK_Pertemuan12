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

<div class="row">
    <div class="col-lg-7">
        <form method="post" action="<?= esc($aksi, 'attr') ?>">
            <?= csrf_field() ?>
            <div class="panel">
                <label class="form-label fw-semibold" for="name">Nama kategori</label>
                <input class="form-control mb-3" type="text" id="name" name="name" required
                       minlength="3" maxlength="60" value="<?= esc(old('name', $kategori['name'] ?? '')) ?>">

                <label class="form-label fw-semibold" for="description">Keterangan</label>
                <textarea class="form-control" id="description" name="description" rows="3"
                          maxlength="200"><?= esc(old('description', $kategori['description'] ?? '')) ?></textarea>
                <div class="form-text">Maksimum 200 karakter.</div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-se-accent" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="<?= base_url('admin/kategori') ?>">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

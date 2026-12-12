<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Kelola Produk</h1>
    <div class="sub">Menambah, mengubah, dan menonaktifkan produk pada katalog ShopEase.</div>
</div>

<?php if ($menipis !== []): ?>
    <div class="alert alert-warning">
        <strong><?= count($menipis) ?> produk</strong> memiliki stok sepuluh atau kurang:
        <?= esc(implode(', ', array_column($menipis, 'name'))) ?>.
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form class="d-flex gap-2" method="get" action="<?= base_url('admin/produk') ?>" role="search">
        <label class="visually-hidden" for="cari">Cari produk</label>
        <input class="form-control" type="search" id="cari" name="cari" value="<?= esc($cari) ?>" placeholder="Cari nama produk">
        <button class="btn btn-se" type="submit">Cari</button>
    </form>
    <a class="btn btn-se-accent" href="<?= base_url('admin/produk/baru') ?>">Tambah Produk</a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-bordered align-middle tabel-se mb-0">
            <thead>
                <tr>
                    <th scope="col" class="text-center">ID</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col" class="text-end">Harga</th>
                    <th scope="col" class="text-center">Stok</th>
                    <th scope="col" class="text-center">Status</th>
                    <th scope="col" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produk as $p): ?>
                    <tr>
                        <td class="text-center"><?= esc($p['id']) ?></td>
                        <td class="fw-semibold"><?= esc($p['name']) ?></td>
                        <td><?= esc($p['category_name'] ?? $p['category']) ?></td>
                        <td class="text-end"><?= rupiah($p['price']) ?></td>
                        <td class="text-center">
                            <?php if ((int) $p['stock'] <= 10): ?>
                                <span class="status status-tunggu"><?= esc($p['stock']) ?></span>
                            <?php else: ?>
                                <?= esc($p['stock']) ?>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ((int) $p['is_active'] === 1): ?>
                                <span class="status status-lunas">Aktif</span>
                            <?php else: ?>
                                <span class="status status-selesai">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-outline-primary btn-sm" href="<?= base_url('admin/produk/' . $p['id'] . '/ubah') ?>">Ubah</a>
                            <?php if ((int) $p['is_active'] === 1): ?>
                                <a class="btn btn-outline-danger btn-sm" href="<?= base_url('admin/produk/' . $p['id'] . '/hapus') ?>">Nonaktifkan</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

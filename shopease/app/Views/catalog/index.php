<?php use App\Libraries\Pengguna; ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php if ((int) $kategoriAktif === 0 && $cari === ''): ?>
    <div class="kepala-halaman">
        <h1>Katalog ShopEase</h1>
        <div class="sub">Peralatan kerja, perlengkapan rumah, pakaian, dan perlengkapan olahraga dalam satu toko.</div>
    </div>
<?php endif; ?>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div class="d-flex flex-wrap gap-2">
        <a class="pil <?= (int) $kategoriAktif === 0 ? 'aktif' : '' ?>" href="<?= base_url('/') ?>">Semua</a>
        <?php foreach ($kategori as $k): ?>
            <a class="pil <?= (int) $kategoriAktif === (int) $k['id'] ? 'aktif' : '' ?>"
               href="<?= base_url('?kategori=' . $k['id']) ?>">
                <?= esc($k['name']) ?> (<?= esc($k['jumlah_produk']) ?>)
            </a>
        <?php endforeach; ?>
    </div>

    <form class="d-flex gap-2" method="get" action="<?= base_url('/') ?>" role="search">
        <label class="visually-hidden" for="cari">Cari produk</label>
        <input class="form-control" type="search" id="cari" name="cari" value="<?= esc($cari) ?>" placeholder="Cari produk">
        <button class="btn btn-se" type="submit">Cari</button>
    </form>
</div>

<?php if ($cari !== ''): ?>
    <p class="text-secondary">Ditemukan <?= count($produk) ?> produk untuk kata kunci <strong><?= esc($cari) ?></strong>.</p>
<?php endif; ?>

<?php if ($produk === []): ?>
    <div class="panel text-center py-5">
        <h2 class="h5 fw-bold">Produk tidak ditemukan</h2>
        <p class="text-secondary mb-3">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
        <a class="btn btn-se" href="<?= base_url('/') ?>">Lihat semua produk</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($produk as $p): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <article class="kartu-produk">
                    <div class="gambar">
                        <?php if (! empty($p['image'])): ?>
                            <img src="<?= base_url('uploads/products/' . $p['image']) ?>" alt="<?= esc($p['name']) ?>">
                        <?php else: ?>
                            <?= esc(strtoupper(mb_substr($p['name'], 0, 2))) ?>
                        <?php endif; ?>
                    </div>
                    <div class="badan">
                        <h3><?= esc($p['name']) ?></h3>
                        <div class="kategori"><?= esc($p['category_name'] ?? $p['category']) ?></div>
                        <div class="harga"><?= rupiah($p['price']) ?></div>
                        <div class="small text-secondary mb-2">
                            Stok <?= esc($p['stock']) ?> <?= esc($p['unit']) ?>
                        </div>
                        <div class="aksi d-grid gap-2">
                            <a class="btn btn-se btn-sm" href="<?= base_url('produk/' . $p['id']) ?>">Detail</a>
                            <?php if ((int) $p['stock'] > 0): ?>
                                <form method="post" action="<?= base_url('keranjang/tambah') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= esc($p['id']) ?>">
                                    <input type="hidden" name="qty" value="1">
                                    <button class="btn btn-se-accent btn-sm w-100" type="submit">Tambah</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm w-100" type="button" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

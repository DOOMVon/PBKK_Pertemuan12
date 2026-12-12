<?php use App\Libraries\Pengguna; ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<nav aria-label="Jejak navigasi" class="mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= base_url('?kategori=' . (int) $produk['category_id']) ?>"><?= esc($produk['category_name'] ?? $produk['category']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= esc($produk['name']) ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel h-100">
            <span class="badge text-bg-primary mb-3"><?= esc($produk['category_name'] ?? $produk['category']) ?></span>
            <h1 class="h3 fw-bold mb-3"><?= esc($produk['name']) ?></h1>
            <h2 class="h6 fw-bold">Deskripsi</h2>
            <p style="text-align: justify;"><?= esc($produk['description']) ?></p>

            <h2 class="h6 fw-bold mt-4">Informasi Produk</h2>
            <table class="table table-sm mb-0">
                <tbody>
                    <tr><th scope="row" class="fw-normal text-secondary" style="width:45%">Kategori</th><td class="text-end fw-semibold"><?= esc($produk['category_name'] ?? $produk['category']) ?></td></tr>
                    <tr><th scope="row" class="fw-normal text-secondary">Satuan</th><td class="text-end fw-semibold">per <?= esc($produk['unit']) ?></td></tr>
                    <tr><th scope="row" class="fw-normal text-secondary">Stok tersedia</th><td class="text-end fw-semibold"><?= esc($produk['stock']) ?> <?= esc($produk['unit']) ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <div class="text-center mb-3">
                <div style="font-size:30px;font-weight:700;color:var(--se-accent)"><?= rupiah($produk['price']) ?></div>
                <div class="text-secondary">per <?= esc($produk['unit']) ?></div>
            </div>

            <?php if ((int) $produk['stock'] > 0): ?>
                <form method="post" action="<?= base_url('keranjang/tambah') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= esc($produk['id']) ?>">
                    <label class="form-label fw-semibold" for="qty">Jumlah</label>
                    <input class="form-control mb-3" type="number" id="qty" name="qty" value="1"
                           min="1" max="<?= esc($produk['stock']) ?>" required>
                    <button class="btn btn-se-accent w-100 mb-2" type="submit">Tambah ke Keranjang</button>
                </form>
            <?php else: ?>
                <div class="alert alert-secondary text-center mb-2">Stok produk ini sedang habis.</div>
            <?php endif; ?>

            <a class="btn btn-outline-secondary w-100" href="<?= base_url('keranjang') ?>">Lihat Keranjang</a>
        </div>
    </div>
</div>

<?php if ($serupa !== []): ?>
    <h2 class="h5 fw-bold mt-5 mb-3">Produk Lain pada Kategori Ini</h2>
    <div class="row g-4">
        <?php foreach ($serupa as $s): ?>
            <div class="col-sm-6 col-lg-4">
                <article class="kartu-produk">
                    <div class="gambar"><?= esc(strtoupper(mb_substr($s['name'], 0, 2))) ?></div>
                    <div class="badan">
                        <h3><?= esc($s['name']) ?></h3>
                        <div class="kategori"><?= esc($s['category_name'] ?? $s['category']) ?></div>
                        <div class="harga"><?= rupiah($s['price']) ?></div>
                        <div class="aksi">
                            <a class="btn btn-se btn-sm w-100" href="<?= base_url('produk/' . $s['id']) ?>">Detail</a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

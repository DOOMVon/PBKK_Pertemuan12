<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 fw-bold mb-4">Keranjang Belanja</h1>

<?php if ($rincian['baris'] === []): ?>
    <div class="panel text-center py-5">
        <h2 class="h5 fw-bold">Keranjang masih kosong</h2>
        <p class="text-secondary mb-3">Pilih produk pada katalog untuk memulai pesanan.</p>
        <a class="btn btn-se" href="<?= base_url('/') ?>">Lihat Katalog</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Produk</th>
                                <th scope="col" class="text-end">Harga</th>
                                <th scope="col" class="text-center" style="width:165px">Jumlah</th>
                                <th scope="col" class="text-end">Subtotal</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rincian['baris'] as $b): ?>
                                <tr>
                                    <td>
                                        <a class="fw-semibold text-decoration-none" href="<?= base_url('produk/' . $b['id']) ?>"><?= esc($b['name']) ?></a>
                                        <div class="small text-secondary"><?= esc($b['category']) ?></div>
                                    </td>
                                    <td class="text-end"><?= rupiah($b['price']) ?></td>
                                    <td>
                                        <form class="d-flex gap-1" method="post" action="<?= base_url('keranjang/ubah') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="product_id" value="<?= esc($b['id']) ?>">
                                            <label class="visually-hidden" for="qty<?= esc($b['id']) ?>">Jumlah <?= esc($b['name']) ?></label>
                                            <input class="form-control form-control-sm" type="number" id="qty<?= esc($b['id']) ?>"
                                                   name="qty" value="<?= esc($b['qty']) ?>" min="1" max="<?= esc($b['stock']) ?>">
                                            <button class="btn btn-outline-secondary btn-sm" type="submit">Ubah</button>
                                        </form>
                                    </td>
                                    <td class="text-end fw-semibold"><?= rupiah($b['subtotal']) ?></td>
                                    <td class="text-end">
                                        <a class="btn btn-outline-danger btn-sm" href="<?= base_url('keranjang/hapus/' . $b['id']) ?>">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a class="btn btn-outline-secondary btn-sm mt-3" href="<?= base_url('/') ?>">Lanjut Belanja</a>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <h2 class="panel-judul">Ringkasan</h2>
                <div class="ringkas-baris">
                    <span>Jumlah barang</span>
                    <span><?= esc($rincian['unit']) ?> item</span>
                </div>
                <div class="ringkas-baris total">
                    <span>Total</span>
                    <span><?= rupiah($rincian['total']) ?></span>
                </div>
                <a class="btn btn-se-accent w-100 mt-3" href="<?= base_url('checkout') ?>">Lanjut ke Checkout</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pesanan <span class="kode"><?= esc($pesanan['order_code']) ?></span></h1>
        <div class="text-secondary"><?= esc($pesanan['user_name']) ?>, dibuat <?= esc($pesanan['created_at']) ?></div>
    </div>
    <span class="status <?= esc(kelas_status($pesanan['status'])) ?>"><?= esc(label_status($pesanan['status'])) ?></span>
</div>

<div class="alert alert-light border">
    Halaman ini bersifat hanya baca. Tindakan verifikasi pembayaran merupakan wewenang admin.
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <h2 class="panel-judul">Barang Dipesan</h2>
            <?= view('orders/_items', ['items' => $pesanan['items']]) ?>
            <div class="ringkas-baris total mt-3">
                <span>Total</span>
                <span><?= rupiah($pesanan['total']) ?></span>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <h2 class="panel-judul">Data Pengiriman</h2>
            <table class="table table-sm mb-0">
                <tbody>
                    <tr><th scope="row" class="fw-normal text-secondary" style="width:35%">Pembeli</th><td class="fw-semibold"><?= esc($pesanan['user_name']) ?></td></tr>
                    <tr><th scope="row" class="fw-normal text-secondary">Telepon</th><td><?= esc($pesanan['user_phone']) ?></td></tr>
                    <tr><th scope="row" class="fw-normal text-secondary">Alamat</th><td style="text-align: justify;"><?= esc($pesanan['shipping_address']) ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<a class="btn btn-outline-secondary mt-4" href="<?= base_url('operator/pesanan') ?>">Kembali ke Daftar</a>

<?= $this->endSection() ?>

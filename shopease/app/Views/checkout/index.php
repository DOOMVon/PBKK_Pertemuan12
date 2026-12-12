<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 fw-bold mb-4">Checkout</h1>

<form method="post" action="<?= base_url('checkout/proses') ?>">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel">
                <h2 class="panel-judul">Data Pembeli</h2>
                <table class="table table-sm mb-4">
                    <tbody>
                        <tr><th scope="row" class="fw-normal text-secondary" style="width:38%">Nama</th><td class="fw-semibold"><?= esc($pengguna['name']) ?></td></tr>
                        <tr><th scope="row" class="fw-normal text-secondary">Surat elektronik</th><td><?= esc($pengguna['email']) ?></td></tr>
                        <tr><th scope="row" class="fw-normal text-secondary">Telepon</th><td><?= esc($pengguna['phone']) ?></td></tr>
                    </tbody>
                </table>

                <label class="form-label fw-semibold" for="shipping_address">Alamat pengiriman</label>
                <textarea class="form-control" id="shipping_address" name="shipping_address" rows="4" required
                          minlength="10"><?= esc(old('shipping_address', $pengguna['address'] ?? '')) ?></textarea>
                <div class="form-text">Sertakan nama jalan, kelurahan, kecamatan, dan kota.</div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="panel">
                <h2 class="panel-judul">Rincian Pesanan</h2>
                <?php foreach ($rincian['baris'] as $b): ?>
                    <div class="ringkas-baris">
                        <span><?= esc($b['name']) ?> <span class="text-secondary">x<?= esc($b['qty']) ?></span></span>
                        <span><?= rupiah($b['subtotal']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="ringkas-baris total">
                    <span>Total</span>
                    <span><?= rupiah($rincian['total']) ?></span>
                </div>

                <div class="alert alert-light border mt-3 mb-3 small">
                    Pesanan dibuat dengan status menunggu pembayaran. Bukti transfer diunggah
                    pada halaman rincian pesanan setelah langkah ini.
                </div>

                <button class="btn btn-se-accent w-100" type="submit">Buat Pesanan</button>
                <a class="btn btn-outline-secondary w-100 mt-2" href="<?= base_url('keranjang') ?>">Kembali ke Keranjang</a>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pesanan <span class="kode"><?= esc($pesanan['order_code']) ?></span></h1>
        <div class="text-secondary"><?= esc($pesanan['user_name']) ?>, dibuat <?= esc($pesanan['created_at']) ?></div>
    </div>
    <span class="status <?= esc(kelas_status($pesanan['status'])) ?>"><?= esc(label_status($pesanan['status'])) ?></span>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel mb-4">
            <h2 class="panel-judul">Barang Dipesan</h2>
            <?= view('orders/_items', ['items' => $pesanan['items']]) ?>
            <div class="ringkas-baris total mt-3">
                <span>Total</span>
                <span><?= rupiah($pesanan['total']) ?></span>
            </div>
        </div>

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

    <div class="col-lg-5">
        <div class="panel">
            <h2 class="panel-judul">Bukti Pembayaran</h2>

            <?php if (! empty($pesanan['payment_proof'])): ?>
                <img class="bukti mb-3" src="<?= base_url('uploads/proofs/' . $pesanan['payment_proof']) ?>"
                     alt="Bukti pembayaran <?= esc($pesanan['order_code']) ?>">
            <?php else: ?>
                <p class="text-secondary">Pembeli belum mengunggah bukti pembayaran.</p>
            <?php endif; ?>

            <?php if ($pesanan['status'] === 'waiting_verification'): ?>
                <form method="post" action="<?= base_url('admin/pesanan/' . $pesanan['id'] . '/verifikasi') ?>" class="mb-3">
                    <?= csrf_field() ?>
                    <button class="btn btn-se-accent w-100" type="submit">Setujui Pembayaran</button>
                </form>

                <form method="post" action="<?= base_url('admin/pesanan/' . $pesanan['id'] . '/tolak') ?>">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold" for="note">Alasan penolakan</label>
                    <input class="form-control mb-2" type="text" id="note" name="note" maxlength="180"
                           placeholder="Nominal tidak sesuai">
                    <button class="btn btn-outline-danger w-100" type="submit">Tolak Pembayaran</button>
                </form>
            <?php elseif ($pesanan['status'] === 'paid'): ?>
                <form method="post" action="<?= base_url('admin/pesanan/' . $pesanan['id'] . '/kirim') ?>">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold" for="tracking_number">Nomor resi pengiriman</label>
                    <input class="form-control mb-2" type="text" id="tracking_number" name="tracking_number"
                           minlength="6" maxlength="40" placeholder="JNE1234567890" required>
                    <button class="btn btn-se-accent w-100" type="submit">Tandai Sedang Dikirim</button>
                </form>
            <?php else: ?>
                <div class="alert alert-light border mb-0 small">
                    Tidak ada tindakan yang tersedia pada status ini.
                    <?php if (! empty($pesanan['tracking_number'])): ?>
                        <br>Nomor resi: <strong><?= esc($pesanan['tracking_number']) ?></strong>
                    <?php endif; ?>
                    <?php if (! empty($pesanan['note'])): ?>
                        <br>Catatan: <?= esc($pesanan['note']) ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<a class="btn btn-outline-secondary mt-4" href="<?= base_url('admin/pesanan') ?>">Kembali ke Daftar</a>

<?= $this->endSection() ?>

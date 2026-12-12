<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Pesanan <span class="kode"><?= esc($pesanan['order_code']) ?></span></h1>
        <div class="text-secondary">Dibuat pada <?= esc($pesanan['created_at']) ?></div>
    </div>
    <span class="status <?= esc(kelas_status($pesanan['status'])) ?>"><?= esc(label_status($pesanan['status'])) ?></span>
</div>

<?php if ($pesanan['status'] === 'rejected' && ! empty($pesanan['note'])): ?>
    <div class="alert alert-danger">
        Pembayaran ditolak dengan alasan: <?= esc($pesanan['note']) ?>. Silakan unggah ulang bukti pembayaran.
    </div>
<?php endif; ?>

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
            <h2 class="panel-judul">Alamat Pengiriman</h2>
            <p class="mb-0" style="text-align: justify;"><?= esc($pesanan['shipping_address']) ?></p>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <h2 class="panel-judul">Bukti Pembayaran</h2>

            <?php if (! empty($pesanan['payment_proof'])): ?>
                <img class="bukti mb-3" src="<?= base_url('uploads/proofs/' . $pesanan['payment_proof']) ?>"
                     alt="Bukti pembayaran pesanan <?= esc($pesanan['order_code']) ?>">
            <?php else: ?>
                <p class="text-secondary">Bukti pembayaran belum diunggah.</p>
            <?php endif; ?>

            <?php if (in_array($pesanan['status'], ['pending_payment', 'rejected'], true)): ?>
                <form method="post" action="<?= base_url('pesanan-saya/' . $pesanan['id'] . '/bukti') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <label class="form-label fw-semibold" for="payment_proof">Unggah bukti transfer</label>
                    <input class="form-control mb-2" type="file" id="payment_proof" name="payment_proof"
                           accept="image/png,image/jpeg,image/webp" required>
                    <div class="form-text mb-3">Format JPG, PNG, atau WEBP dengan ukuran maksimum dua megabita.</div>
                    <button class="btn btn-se-accent w-100" type="submit">Kirim Bukti Pembayaran</button>
                </form>
            <?php elseif ($pesanan['status'] === 'shipped'): ?>
                <div class="alert alert-light border small mb-3">
                    Paket sedang dikirim dengan nomor resi <strong><?= esc($pesanan['tracking_number']) ?></strong>.
                </div>
                <form method="post" action="<?= base_url('pesanan-saya/' . $pesanan['id'] . '/terima') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-se-accent w-100" type="submit">Konfirmasi Pesanan Diterima</button>
                </form>
            <?php elseif ($pesanan['status'] === 'completed'): ?>
                <div class="alert alert-light border mb-0 small">
                    Pesanan selesai pada <?= esc($pesanan['completed_at']) ?> dengan nomor resi
                    <strong><?= esc($pesanan['tracking_number']) ?></strong>.
                </div>
            <?php else: ?>
                <div class="alert alert-light border mb-0 small">
                    Bukti pembayaran sedang diproses dan tidak dapat diubah pada status ini.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<a class="btn btn-outline-secondary mt-4" href="<?= base_url('pesanan-saya') ?>">Kembali ke Daftar Pesanan</a>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Dasbor Saya</h1>
    <div class="sub">Ringkasan pesanan, tagihan yang belum dibayar, dan pengiriman yang sedang berjalan.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="metrik"><div class="angka"><?= count($semua) ?></div><div class="label">Total pesanan</div></div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="metrik"><div class="angka"><?= count($belumBayar) ?></div><div class="label">Menunggu pembayaran</div></div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="metrik"><div class="angka" style="font-size:21px"><?= rupiah($nilaiTotal) ?></div><div class="label">Nilai seluruh pesanan</div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel h-100">
            <h2 class="panel-judul">Tagihan Belum Dibayar</h2>
            <?php if ($belumBayar === []): ?>
                <p class="text-secondary mb-0">Tidak ada tagihan yang tertunda.</p>
            <?php else: ?>
                <?php foreach ($belumBayar as $p): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <a class="kode text-decoration-none" href="<?= base_url('pesanan-saya/' . $p['id']) ?>"><?= esc($p['order_code']) ?></a>
                            <div><span class="status <?= esc(kelas_status($p['status'])) ?>"><?= esc(label_status($p['status'])) ?></span></div>
                        </div>
                        <span class="fw-semibold"><?= rupiah($p['total']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel h-100">
            <h2 class="panel-judul">Pengiriman Berjalan</h2>
            <?php if ($dikirim === []): ?>
                <p class="text-secondary mb-0">Tidak ada paket yang sedang dikirim.</p>
            <?php else: ?>
                <?php foreach ($dikirim as $p): ?>
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <a class="kode text-decoration-none" href="<?= base_url('pesanan-saya/' . $p['id']) ?>"><?= esc($p['order_code']) ?></a>
                            <span class="fw-semibold"><?= rupiah($p['total']) ?></span>
                        </div>
                        <div class="small text-secondary">Nomor resi <?= esc($p['tracking_number']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<a class="btn btn-se mt-4" href="<?= base_url('pesanan-saya') ?>">Lihat Seluruh Pesanan</a>

<?= $this->endSection() ?>

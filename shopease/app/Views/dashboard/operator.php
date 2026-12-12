<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Dasbor Operator</h1>
    <div class="sub">Pantauan antrean pesanan. Halaman ini bersifat hanya baca.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="metrik"><div class="angka"><?= count($menungguVerif) ?></div><div class="label">Menunggu verifikasi</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik"><div class="angka"><?= count($siapKirim) ?></div><div class="label">Siap dikirim</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik"><div class="angka"><?= count($sedangKirim) ?></div><div class="label">Sedang dikirim</div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik"><div class="angka"><?= esc($hitung['completed'] ?? 0) ?></div><div class="label">Selesai</div></div>
    </div>
</div>

<?php
$kelompok = [
    'Menunggu Verifikasi Admin' => $menungguVerif,
    'Siap Dikirim'              => $siapKirim,
    'Sedang Dikirim'            => $sedangKirim,
];
?>

<div class="row g-4">
    <?php foreach ($kelompok as $judulKelompok => $daftar): ?>
        <div class="col-lg-4">
            <div class="panel h-100">
                <h2 class="panel-judul"><?= esc($judulKelompok) ?></h2>
                <?php if ($daftar === []): ?>
                    <p class="text-secondary mb-0">Tidak ada pesanan pada tahap ini.</p>
                <?php else: ?>
                    <?php foreach ($daftar as $p): ?>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <a class="kode text-decoration-none" href="<?= base_url('operator/pesanan/' . $p['id']) ?>"><?= esc($p['order_code']) ?></a>
                                <div class="small text-secondary"><?= esc($p['user_name']) ?></div>
                            </div>
                            <span class="fw-semibold"><?= rupiah($p['total']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>

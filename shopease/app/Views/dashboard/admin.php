<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Dasbor Admin</h1>
    <div class="sub">Ringkasan katalog, antrean verifikasi, dan pendapatan yang sudah terkonfirmasi.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="metrik">
            <div class="angka"><?= esc($jumlahKategori) ?></div>
            <div class="label">Kategori terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik">
            <div class="angka"><?= esc($produkAktif) ?></div>
            <div class="label">Produk aktif</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik">
            <div class="angka"><?= esc($menungguVerif) ?></div>
            <div class="label">Menunggu verifikasi</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="metrik">
            <div class="angka" style="font-size:21px"><?= rupiah($pendapatan) ?></div>
            <div class="label">Pendapatan terkonfirmasi</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <h2 class="panel-judul">Pesanan Terbaru</h2>
            <?php if ($terbaru === []): ?>
                <p class="text-secondary mb-0">Belum ada pesanan masuk.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle tabel-se mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Kode</th>
                                <th scope="col">Pembeli</th>
                                <th scope="col" class="text-end">Total</th>
                                <th scope="col">Status</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($terbaru as $p): ?>
                                <tr>
                                    <td class="kode"><?= esc($p['order_code']) ?></td>
                                    <td><?= esc($p['user_name']) ?></td>
                                    <td class="text-end fw-semibold"><?= rupiah($p['total']) ?></td>
                                    <td><span class="status <?= esc(kelas_status($p['status'])) ?>"><?= esc(label_status($p['status'])) ?></span></td>
                                    <td class="text-end"><a class="btn btn-se btn-sm" href="<?= base_url('admin/pesanan/' . $p['id']) ?>">Buka</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel mb-4">
            <h2 class="panel-judul">Sebaran Status</h2>
            <?php
            $semuaStatus = ['pending_payment', 'waiting_verification', 'paid', 'shipped', 'completed', 'rejected'];
            ?>
            <?php foreach ($semuaStatus as $s): ?>
                <div class="ringkas-baris">
                    <span class="status <?= esc(kelas_status($s)) ?>"><?= esc(label_status($s)) ?></span>
                    <span class="fw-semibold"><?= esc($hitung[$s] ?? 0) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="panel">
            <h2 class="panel-judul">Stok Menipis</h2>
            <?php if ($stokMenipis === []): ?>
                <p class="text-secondary mb-0">Seluruh produk memiliki stok di atas sepuluh.</p>
            <?php else: ?>
                <?php foreach ($stokMenipis as $p): ?>
                    <div class="ringkas-baris">
                        <span><?= esc($p['name']) ?></span>
                        <span class="status status-tunggu"><?= esc($p['stock']) ?> <?= esc($p['unit']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

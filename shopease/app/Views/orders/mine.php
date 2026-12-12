<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1 class="h3 fw-bold mb-4">Pesanan Saya</h1>

<?php if ($pesanan === []): ?>
    <div class="panel text-center py-5">
        <h2 class="h5 fw-bold">Belum ada pesanan</h2>
        <p class="text-secondary mb-3">Pesanan akan muncul di sini setelah proses checkout.</p>
        <a class="btn btn-se" href="<?= base_url('/') ?>">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="panel">
        <div class="table-responsive">
            <table class="table table-bordered align-middle tabel-se mb-0">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col" class="text-end">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesanan as $p): ?>
                        <tr>
                            <td class="kode"><?= esc($p['order_code']) ?></td>
                            <td><?= esc($p['created_at']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($p['total']) ?></td>
                            <td><span class="status <?= esc(kelas_status($p['status'])) ?>"><?= esc(label_status($p['status'])) ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-se btn-sm" href="<?= base_url('pesanan-saya/' . $p['id']) ?>">Rincian</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

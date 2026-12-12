<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Pantauan Pesanan</h1>
    <div class="sub">Operator dapat melihat seluruh pesanan namun tidak memiliki hak untuk mengubahnya.</div>
</div>

<div class="row g-3 mb-4">
    <?php
    $ringkas = [
        'pending_payment'      => 'Menunggu pembayaran',
        'waiting_verification' => 'Menunggu verifikasi',
        'paid'                 => 'Siap dikirim',
        'completed'            => 'Selesai',
    ];
    ?>
    <?php foreach ($ringkas as $kunci => $label): ?>
        <div class="col-6 col-lg-3">
            <div class="metrik">
                <div class="angka"><?= esc($hitung[$kunci] ?? 0) ?></div>
                <div class="label"><?= esc($label) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-bordered align-middle tabel-se mb-0">
            <thead>
                <tr>
                    <th scope="col">Kode</th>
                    <th scope="col">Pembeli</th>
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
                        <td><?= esc($p['user_name']) ?></td>
                        <td class="small"><?= esc($p['created_at']) ?></td>
                        <td class="text-end fw-semibold"><?= rupiah($p['total']) ?></td>
                        <td><span class="status <?= esc(kelas_status($p['status'])) ?>"><?= esc(label_status($p['status'])) ?></span></td>
                        <td class="text-end">
                            <a class="btn btn-outline-primary btn-sm" href="<?= base_url('operator/pesanan/' . $p['id']) ?>">Lihat</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Verifikasi Pembayaran</h1>
    <div class="sub">Memeriksa bukti transfer yang dikirim pembeli lalu menyetujui atau menolaknya.</div>
</div>

<div class="row g-3 mb-4">
    <?php
    $ringkas = [
        'waiting_verification' => 'Menunggu verifikasi',
        'pending_payment'      => 'Menunggu pembayaran',
        'paid'                 => 'Pembayaran diterima',
        'rejected'             => 'Pembayaran ditolak',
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

<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="pil <?= $statusAktif === '' ? 'aktif' : '' ?>" href="<?= base_url('admin/pesanan') ?>">Semua</a>
    <?php foreach ($ringkas as $kunci => $label): ?>
        <a class="pil <?= $statusAktif === $kunci ? 'aktif' : '' ?>" href="<?= base_url('admin/pesanan?status=' . $kunci) ?>">
            <?= esc($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="panel">
    <?php if ($pesanan === []): ?>
        <p class="text-secondary mb-0 text-center py-4">Tidak ada pesanan pada penyaringan ini.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle tabel-se mb-0">
                <thead>
                    <tr>
                        <th scope="col">Kode</th>
                        <th scope="col">Pembeli</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col" class="text-end">Total</th>
                        <th scope="col" class="text-center">Bukti</th>
                        <th scope="col">Status</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pesanan as $p): ?>
                        <tr>
                            <td class="kode"><?= esc($p['order_code']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($p['user_name']) ?></div>
                                <div class="small text-secondary"><?= esc($p['user_email']) ?></div>
                            </td>
                            <td class="small"><?= esc($p['created_at']) ?></td>
                            <td class="text-end fw-semibold"><?= rupiah($p['total']) ?></td>
                            <td class="text-center">
                                <?= empty($p['payment_proof']) ? '<span class="text-secondary">Belum ada</span>' : '<span class="status status-lunas">Ada</span>' ?>
                            </td>
                            <td><span class="status <?= esc(kelas_status($p['status'])) ?>"><?= esc(label_status($p['status'])) ?></span></td>
                            <td class="text-end">
                                <a class="btn btn-se btn-sm" href="<?= base_url('admin/pesanan/' . $p['id']) ?>">Periksa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

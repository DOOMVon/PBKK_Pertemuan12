<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="kepala-halaman">
    <h1>Kelola Kategori</h1>
    <div class="sub">Kategori menjadi acuan penyaringan katalog dan wajib dipilih saat menambah produk.</div>
</div>

<div class="d-flex justify-content-end mb-3">
    <a class="btn btn-se-accent" href="<?= base_url('admin/kategori/baru') ?>">Tambah Kategori</a>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-bordered align-middle tabel-se mb-0">
            <thead>
                <tr>
                    <th scope="col" class="text-center">ID</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col" class="text-center">Produk Aktif</th>
                    <th scope="col" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kategori as $k): ?>
                    <tr>
                        <td class="text-center"><?= esc($k['id']) ?></td>
                        <td class="fw-semibold"><?= esc($k['name']) ?></td>
                        <td class="small text-secondary"><?= esc($k['description']) ?></td>
                        <td class="text-center"><?= esc($k['jumlah_produk']) ?></td>
                        <td class="text-center">
                            <a class="btn btn-outline-primary btn-sm" href="<?= base_url('admin/kategori/' . $k['id'] . '/ubah') ?>">Ubah</a>
                            <a class="btn btn-outline-danger btn-sm" href="<?= base_url('admin/kategori/' . $k['id'] . '/hapus') ?>">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="small text-secondary mb-0 mt-3">
        Kategori yang masih dipakai oleh produk tidak dapat dihapus agar relasi pada tabel produk tetap utuh.
    </p>
</div>

<?= $this->endSection() ?>

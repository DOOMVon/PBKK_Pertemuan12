<?php

use App\Libraries\Keranjang;
use App\Libraries\Pengguna;

$sudahMasuk    = Pengguna::masuk();
$peranAktif    = Pengguna::peran();
$namaAktif     = Pengguna::nama();
$unitKeranjang = $peranAktif === 'customer' ? (new Keranjang())->jumlahUnit() : 0;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judul ?? 'ShopEase') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-se">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">ShopEase</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?= url_is('/') ? 'active' : '' ?>" href="<?= base_url('/') ?>">Katalog</a></li>

                <?php if ($sudahMasuk): ?>
                    <li class="nav-item"><a class="nav-link <?= url_is('dashboard') ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">Dasbor</a></li>
                <?php endif; ?>

                <?php if ($peranAktif === 'customer'): ?>
                    <li class="nav-item"><a class="nav-link <?= url_is('pesanan-saya*') ? 'active' : '' ?>" href="<?= base_url('pesanan-saya') ?>">Pesanan Saya</a></li>
                <?php endif; ?>

                <?php if ($peranAktif === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link <?= url_is('admin/kategori*') ? 'active' : '' ?>" href="<?= base_url('admin/kategori') ?>">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('admin/produk*') ? 'active' : '' ?>" href="<?= base_url('admin/produk') ?>">Produk</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('admin/pesanan*') ? 'active' : '' ?>" href="<?= base_url('admin/pesanan') ?>">Verifikasi Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link <?= url_is('operator/pesanan*') ? 'active' : '' ?>" href="<?= base_url('operator/pesanan') ?>">Pantauan</a></li>
                <?php endif; ?>

                <?php if ($peranAktif === 'operator'): ?>
                    <li class="nav-item"><a class="nav-link <?= url_is('operator/pesanan*') ? 'active' : '' ?>" href="<?= base_url('operator/pesanan') ?>">Pantauan Pesanan</a></li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                <?php if ($peranAktif === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('keranjang*') ? 'active' : '' ?>" href="<?= base_url('keranjang') ?>">
                            Keranjang<?php if ($unitKeranjang > 0): ?><span class="lencana"><?= esc($unitKeranjang) ?></span><?php endif; ?>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($sudahMasuk): ?>
                    <li class="nav-item d-flex align-items-center gap-2 ms-lg-3">
                        <span class="peran"><?= esc(strtoupper((string) $peranAktif)) ?></span>
                        <span class="text-white small"><?= esc($namaAktif) ?></span>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('keluar') ?>">Keluar</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link <?= url_is('masuk') ? 'active' : '' ?>" href="<?= base_url('masuk') ?>">Masuk</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-se-accent btn-sm" href="<?= base_url('daftar') ?>">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('sukses')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('galat')): ?>
        <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('galat')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="kaki">
    <div class="container">
        <p class="mb-1">ShopEase, tugas Pemrograman Berbasis Kerangka Kerja</p>
        <p class="mb-0">Malvin Jonathan, 5025241238, CodeIgniter 4</p>
    </div>
</footer>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>

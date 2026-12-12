<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Catalog::index');
$routes->get('produk/(:num)', 'Catalog::detail/$1');

$routes->get('daftar', 'AuthController::formDaftar');
$routes->post('daftar', 'AuthController::prosesDaftar');
$routes->get('masuk', 'AuthController::formMasuk');
$routes->post('masuk', 'AuthController::prosesMasuk');
$routes->get('keluar', 'AuthController::keluar');

$routes->get('dashboard', 'DashboardController::index', ['filter' => 'role']);

$routes->group('', ['filter' => 'role:customer'], static function ($routes) {
    $routes->get('keranjang', 'Keranjang::index');
    $routes->post('keranjang/tambah', 'Keranjang::tambah');
    $routes->post('keranjang/ubah', 'Keranjang::ubah');
    $routes->get('keranjang/hapus/(:num)', 'Keranjang::hapus/$1');

    $routes->get('checkout', 'Checkout::index');
    $routes->post('checkout/proses', 'Checkout::proses');

    $routes->get('pesanan-saya', 'PesananSaya::index');
    $routes->get('pesanan-saya/(:num)', 'PesananSaya::detail/$1');
    $routes->post('pesanan-saya/(:num)/bukti', 'PesananSaya::unggahBukti/$1');
    $routes->post('pesanan-saya/(:num)/terima', 'PesananSaya::konfirmasiTerima/$1');
});

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('kategori', 'Admin\CategoryController::index');
    $routes->get('kategori/baru', 'Admin\CategoryController::baru');
    $routes->post('kategori', 'Admin\CategoryController::simpan');
    $routes->get('kategori/(:num)/ubah', 'Admin\CategoryController::ubah/$1');
    $routes->post('kategori/(:num)', 'Admin\CategoryController::perbarui/$1');
    $routes->get('kategori/(:num)/hapus', 'Admin\CategoryController::hapus/$1');

    $routes->get('produk', 'Admin\ProductController::index');
    $routes->get('produk/baru', 'Admin\ProductController::baru');
    $routes->post('produk', 'Admin\ProductController::simpan');
    $routes->get('produk/(:num)/ubah', 'Admin\ProductController::ubah/$1');
    $routes->post('produk/(:num)', 'Admin\ProductController::perbarui/$1');
    $routes->get('produk/(:num)/hapus', 'Admin\ProductController::hapus/$1');

    $routes->get('pesanan', 'Admin\OrderController::index');
    $routes->get('pesanan/(:num)', 'Admin\OrderController::detail/$1');
    $routes->post('pesanan/(:num)/verifikasi', 'Admin\OrderController::verifikasi/$1');
    $routes->post('pesanan/(:num)/tolak', 'Admin\OrderController::tolak/$1');
    $routes->post('pesanan/(:num)/kirim', 'Admin\OrderController::kirim/$1');
});

$routes->group('operator', ['filter' => 'role:admin,operator'], static function ($routes) {
    $routes->get('pesanan', 'Operator\OrderController::index');
    $routes->get('pesanan/(:num)', 'Operator\OrderController::detail/$1');
});

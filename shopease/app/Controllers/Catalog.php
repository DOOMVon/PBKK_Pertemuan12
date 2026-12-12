<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Catalog extends BaseController
{
    public function index(): string
    {
        $produk      = new ProductModel();
        $kategoriId  = (int) $this->request->getGet('kategori');
        $cari        = trim((string) $this->request->getGet('cari'));

        return view('catalog/index', [
            'judul'         => 'Katalog Produk',
            'produk'        => $produk->katalog($kategoriId, $cari),
            'kategori'      => (new CategoryModel())->denganJumlahProduk(),
            'kategoriAktif' => $kategoriId,
            'cari'          => $cari,
        ]);
    }

    public function detail(int $id): string
    {
        $model  = new ProductModel();
        $produk = $model->satu($id);

        if ($produk === null || (int) $produk['is_active'] !== 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $serupa = $model->dasar()
            ->where('products.category_id', $produk['category_id'])
            ->where('products.id !=', $id)
            ->where('products.is_active', 1)
            ->orderBy('products.name', 'ASC')
            ->findAll(3);

        return view('catalog/detail', [
            'judul'  => $produk['name'],
            'produk' => $produk,
            'serupa' => $serupa,
        ]);
    }
}

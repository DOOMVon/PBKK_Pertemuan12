<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index(): string
    {
        $model = new ProductModel();
        $cari  = trim((string) $this->request->getGet('cari'));

        $builder = $model->dasar();
        if ($cari !== '') {
            $builder = $builder->like('products.name', $cari);
        }

        return view('admin/products/index', [
            'judul'  => 'Kelola Produk',
            'produk' => $builder->orderBy('products.id', 'DESC')->findAll(),
            'cari'   => $cari,
            'menipis'=> (new ProductModel())->stokMenipis(),
        ]);
    }

    public function baru(): string
    {
        return view('admin/products/form', [
            'judul'    => 'Tambah Produk',
            'produk'   => null,
            'kategori' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'aksi'     => base_url('admin/produk'),
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('galat', 'Periksa kembali isian formulir.');
        }

        $data = $this->dariFormulir();
        $data['created_at'] = date('Y-m-d H:i:s');

        $gambar = $this->simpanGambar();
        if ($gambar !== null) {
            $data['image'] = $gambar;
        }

        (new ProductModel())->insert($data);

        return redirect()->to('admin/produk')->with('sukses', 'Produk berhasil ditambahkan.');
    }

    public function ubah(int $id): string
    {
        $produk = (new ProductModel())->find($id);

        if ($produk === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return view('admin/products/form', [
            'judul'    => 'Ubah Produk',
            'produk'   => $produk,
            'kategori' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'aksi'     => base_url('admin/produk/' . $id),
        ]);
    }

    public function perbarui(int $id)
    {
        $model  = new ProductModel();
        $produk = $model->find($id);

        if ($produk === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()->with('galat', 'Periksa kembali isian formulir.');
        }

        $data = $this->dariFormulir();

        $gambar = $this->simpanGambar();
        if ($gambar !== null) {
            $data['image'] = $gambar;
        }

        $model->update($id, $data);

        return redirect()->to('admin/produk')->with('sukses', 'Produk berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $model  = new ProductModel();
        $produk = $model->find($id);

        if ($produk === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        $model->update($id, ['is_active' => 0]);

        return redirect()->to('admin/produk')->with('sukses', 'Produk dinonaktifkan dari katalog.');
    }

    private function aturan(): array
    {
        return [
            'name'        => 'required|min_length[3]|max_length[120]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'price'       => 'required|is_natural_no_zero',
            'stock'       => 'required|is_natural',
            'unit'        => 'required|max_length[20]',
            'description' => 'permit_empty|max_length[600]',
        ];
    }

    private function dariFormulir(): array
    {
        return [
            'name'        => $this->request->getPost('name'),
            'category_id' => (int) $this->request->getPost('category_id'),
            'category'    => (new CategoryModel())->find((int) $this->request->getPost('category_id'))['name'] ?? '',
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'unit'        => $this->request->getPost('unit'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') !== null ? 1 : 0,
        ];
    }

    private function simpanGambar(): ?string
    {
        $berkas = $this->request->getFile('image');

        if ($berkas === null || ! $berkas->isValid()) {
            return null;
        }

        if (! in_array($berkas->getExtension(), ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $nama = $berkas->getRandomName();
        $berkas->move(FCPATH . 'uploads/products', $nama);

        return $nama;
    }
}

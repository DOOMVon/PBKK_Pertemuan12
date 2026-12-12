<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        return view('admin/categories/index', [
            'judul'    => 'Kelola Kategori',
            'kategori' => (new CategoryModel())->denganJumlahProduk(),
        ]);
    }

    public function baru(): string
    {
        return view('admin/categories/form', [
            'judul'    => 'Tambah Kategori',
            'kategori' => null,
            'aksi'     => base_url('admin/kategori'),
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan(), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new CategoryModel())->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('admin/kategori')->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function ubah(int $id): string
    {
        $kategori = (new CategoryModel())->find($id);

        if ($kategori === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return view('admin/categories/form', [
            'judul'    => 'Ubah Kategori',
            'kategori' => $kategori,
            'aksi'     => base_url('admin/kategori/' . $id),
        ]);
    }

    public function perbarui(int $id)
    {
        $model = new CategoryModel();

        if ($model->find($id) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        if (! $this->validate($this->aturan($id), $this->pesan())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('admin/kategori')->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $model    = new CategoryModel();
        $kategori = $model->find($id);

        if ($kategori === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $dipakai = $model->dipakai($id);

        if ($dipakai > 0) {
            return redirect()->to('admin/kategori')
                ->with('galat', 'Kategori ' . $kategori['name'] . ' masih dipakai oleh ' . $dipakai . ' produk dan tidak dapat dihapus.');
        }

        $model->delete($id);

        return redirect()->to('admin/kategori')->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function aturan(?int $id = null): array
    {
        $unik = $id === null ? 'is_unique[categories.name]' : 'is_unique[categories.name,id,' . $id . ']';

        return [
            'name'        => 'required|min_length[3]|max_length[60]|' . $unik,
            'description' => 'permit_empty|max_length[200]',
        ];
    }

    private function pesan(): array
    {
        return [
            'name' => [
                'required'   => 'Nama kategori wajib diisi.',
                'min_length' => 'Nama kategori minimal 3 karakter.',
                'max_length' => 'Nama kategori maksimal 60 karakter.',
                'is_unique'  => 'Nama kategori tersebut sudah dipakai.',
            ],
            'description' => [
                'max_length' => 'Keterangan maksimal 200 karakter.',
            ],
        ];
    }
}

<?php

namespace App\Controllers;

use App\Libraries\Keranjang as LayananKeranjang;

class Keranjang extends BaseController
{
    public function index(): string
    {
        $layanan = new LayananKeranjang();

        return view('cart/index', [
            'judul'   => 'Keranjang Belanja',
            'rincian' => $layanan->rincian(),
        ]);
    }

    public function tambah()
    {
        $pesan = (new LayananKeranjang())->tambah(
            (int) $this->request->getPost('product_id'),
            max(1, (int) $this->request->getPost('qty'))
        );

        if ($pesan !== '') {
            return redirect()->back()->with('galat', $pesan);
        }

        return redirect()->to('keranjang')->with('sukses', 'Produk dimasukkan ke keranjang.');
    }

    public function ubah()
    {
        $pesan = (new LayananKeranjang())->ubah(
            (int) $this->request->getPost('product_id'),
            (int) $this->request->getPost('qty')
        );

        if ($pesan !== '') {
            return redirect()->to('keranjang')->with('galat', $pesan);
        }

        return redirect()->to('keranjang')->with('sukses', 'Jumlah diperbarui.');
    }

    public function hapus(int $produkId)
    {
        (new LayananKeranjang())->hapus($produkId);

        return redirect()->to('keranjang')->with('sukses', 'Produk dikeluarkan dari keranjang.');
    }
}

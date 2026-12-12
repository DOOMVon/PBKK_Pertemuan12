<?php

namespace App\Libraries;

use App\Models\ProductModel;
use CodeIgniter\Session\Session;

class Keranjang
{
    public const KUNCI = 'keranjang';

    private Session $session;
    private ProductModel $produk;

    public function __construct()
    {
        $this->session = session();
        $this->produk  = new ProductModel();
    }

    public function isi(): array
    {
        $isi = $this->session->get(self::KUNCI);

        return is_array($isi) ? $isi : [];
    }

    public function jumlahUnit(): int
    {
        return array_sum($this->isi());
    }

    public function tambah(int $produkId, int $jumlah): string
    {
        $produk = $this->produk->find($produkId);

        if ($produk === null || (int) $produk['is_active'] !== 1) {
            return 'Produk tidak tersedia.';
        }

        $isi     = $this->isi();
        $diminta = (int) ($isi[$produkId] ?? 0) + $jumlah;

        if ($diminta > (int) $produk['stock']) {
            return 'Stok ' . $produk['name'] . ' tersisa ' . $produk['stock'] . ' ' . $produk['unit'] . '.';
        }

        $isi[$produkId] = $diminta;
        $this->session->set(self::KUNCI, $isi);

        return '';
    }

    public function ubah(int $produkId, int $jumlah): string
    {
        if ($jumlah <= 0) {
            $this->hapus($produkId);

            return '';
        }

        $produk = $this->produk->find($produkId);

        if ($produk === null) {
            return 'Produk tidak tersedia.';
        }

        if ($jumlah > (int) $produk['stock']) {
            return 'Stok ' . $produk['name'] . ' tersisa ' . $produk['stock'] . ' ' . $produk['unit'] . '.';
        }

        $isi            = $this->isi();
        $isi[$produkId] = $jumlah;
        $this->session->set(self::KUNCI, $isi);

        return '';
    }

    public function hapus(int $produkId): void
    {
        $isi = $this->isi();
        unset($isi[$produkId]);
        $this->session->set(self::KUNCI, $isi);
    }

    public function kosongkan(): void
    {
        $this->session->remove(self::KUNCI);
    }

    public function rincian(): array
    {
        $isi = $this->isi();

        if ($isi === []) {
            return ['baris' => [], 'total' => 0, 'unit' => 0];
        }

        $baris = [];
        $total = 0;

        foreach ($this->produk->whereIn('id', array_keys($isi))->findAll() as $produk) {
            $jumlah = (int) $isi[$produk['id']];
            $nilai  = $jumlah * (int) $produk['price'];
            $total += $nilai;

            $produk['qty']      = $jumlah;
            $produk['subtotal'] = $nilai;
            $baris[]            = $produk;
        }

        return ['baris' => $baris, 'total' => $total, 'unit' => array_sum($isi)];
    }
}

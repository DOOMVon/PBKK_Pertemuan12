<?php

namespace App\Controllers;

use App\Libraries\Pengguna;
use App\Models\CategoryModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        return match (Pengguna::peran()) {
            'admin'    => $this->admin(),
            'operator' => $this->operator(),
            default    => $this->pelanggan(),
        };
    }

    private function admin(): string
    {
        $pesanan  = new OrderModel();
        $produk   = new ProductModel();
        $kategori = new CategoryModel();
        $hitung   = $pesanan->hitungPerStatus();

        $pendapatan = (int) (db_connect()->table('orders')
            ->selectSum('total', 'jumlah')
            ->whereIn('status', ['paid', 'shipped', 'completed'])
            ->get()
            ->getRowArray()['jumlah'] ?? 0);

        return view('dashboard/admin', [
            'judul'         => 'Dasbor Admin',
            'jumlahKategori'=> $kategori->countAllResults(),
            'produkAktif'   => $produk->jumlahAktif(),
            'menungguVerif' => $hitung['waiting_verification'] ?? 0,
            'pendapatan'    => $pendapatan,
            'hitung'        => $hitung,
            'terbaru'       => $pesanan->dasar()->orderBy('orders.id', 'DESC')->findAll(5),
            'stokMenipis'   => $produk->stokMenipis(),
        ]);
    }

    private function operator(): string
    {
        $pesanan = new OrderModel();

        return view('dashboard/operator', [
            'judul'         => 'Dasbor Operator',
            'menungguVerif' => $pesanan->perStatus(['waiting_verification']),
            'siapKirim'     => $pesanan->perStatus(['paid']),
            'sedangKirim'   => $pesanan->perStatus(['shipped']),
            'hitung'        => $pesanan->hitungPerStatus(),
        ]);
    }

    private function pelanggan(): string
    {
        $pesanan = new OrderModel();
        $id      = (int) Pengguna::id();
        $semua   = $pesanan->milikPengguna($id);

        $belumBayar = array_values(array_filter($semua, static fn (array $p): bool => in_array($p['status'], ['pending_payment', 'rejected'], true)));
        $dikirim    = array_values(array_filter($semua, static fn (array $p): bool => $p['status'] === 'shipped'));

        return view('dashboard/customer', [
            'judul'      => 'Dasbor Saya',
            'semua'      => $semua,
            'belumBayar' => $belumBayar,
            'dikirim'    => $dikirim,
            'nilaiTotal' => array_sum(array_map(static fn (array $p): int => (int) $p['total'], $semua)),
        ]);
    }
}

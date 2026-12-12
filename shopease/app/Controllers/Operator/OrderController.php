<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        return view('operator/orders/index', [
            'judul'   => 'Pantauan Pesanan',
            'pesanan' => (new OrderModel())->dasar()->orderBy('orders.id', 'DESC')->findAll(),
            'hitung'  => (new OrderModel())->hitungPerStatus(),
        ]);
    }

    public function detail(int $id): string
    {
        $pesanan = (new OrderModel())->denganItem($id);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('operator/orders/detail', [
            'judul'   => 'Pesanan ' . $pesanan['order_code'],
            'pesanan' => $pesanan,
        ]);
    }
}

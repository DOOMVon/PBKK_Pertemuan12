<?php

namespace App\Controllers;

use App\Libraries\Keranjang as LayananKeranjang;
use App\Libraries\Pengguna;
use App\Models\OrderModel;

class Checkout extends BaseController
{
    public function index()
    {
        $pengguna = Pengguna::aktif();

        if ($pengguna === null) {
            return redirect()->to('masuk')->with('galat', 'Silakan masuk terlebih dahulu.');
        }

        $rincian = (new LayananKeranjang())->rincian();

        if ($rincian['baris'] === []) {
            return redirect()->to('keranjang')->with('galat', 'Keranjang masih kosong.');
        }

        return view('checkout/index', [
            'judul'    => 'Checkout',
            'rincian'  => $rincian,
            'pengguna' => $pengguna,
        ]);
    }

    public function proses()
    {
        $pengguna = Pengguna::aktif();

        if ($pengguna === null) {
            return redirect()->to('masuk')->with('galat', 'Silakan masuk terlebih dahulu.');
        }

        $layanan = new LayananKeranjang();
        $rincian = $layanan->rincian();

        if ($rincian['baris'] === []) {
            return redirect()->to('keranjang')->with('galat', 'Keranjang masih kosong.');
        }

        if (! $this->validate(['shipping_address' => 'required|min_length[10]'])) {
            return redirect()->back()->withInput()->with('galat', 'Alamat pengiriman minimal sepuluh karakter.');
        }

        $db      = db_connect();
        $pesanan = new OrderModel();
        $sekarang = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            $kode = $pesanan->buatKode();

            $pesanan->insert([
                'order_code'       => $kode,
                'user_id'          => (int) $pengguna['id'],
                'total'            => $rincian['total'],
                'shipping_address' => $this->request->getPost('shipping_address'),
                'status'           => 'pending_payment',
                'created_at'       => $sekarang,
                'updated_at'       => $sekarang,
            ]);

            $orderId = (int) $pesanan->getInsertID();

            foreach ($rincian['baris'] as $baris) {
                $db->table('order_items')->insert([
                    'order_id'   => $orderId,
                    'product_id' => (int) $baris['id'],
                    'name'       => $baris['name'],
                    'price'      => (int) $baris['price'],
                    'qty'        => (int) $baris['qty'],
                    'subtotal'   => (int) $baris['subtotal'],
                ]);

                $db->query(
                    'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?',
                    [(int) $baris['qty'], (int) $baris['id'], (int) $baris['qty']]
                );

                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException('Stok ' . $baris['name'] . ' tidak lagi mencukupi.');
                }
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('galat', $e->getMessage());
        }

        $layanan->kosongkan();

        return redirect()->to('pesanan-saya/' . $orderId)
            ->with('sukses', 'Pesanan ' . $kode . ' dibuat. Unggah bukti pembayaran untuk melanjutkan.');
    }
}

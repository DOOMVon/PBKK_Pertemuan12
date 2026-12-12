<?php

namespace App\Controllers;

use App\Libraries\Pengguna;
use App\Models\OrderModel;

class PesananSaya extends BaseController
{
    public function index()
    {
        $pengguna = Pengguna::aktif();

        if ($pengguna === null) {
            return redirect()->to('masuk')->with('galat', 'Silakan masuk terlebih dahulu.');
        }

        return view('orders/mine', [
            'judul'   => 'Pesanan Saya',
            'pesanan' => (new OrderModel())->milikPengguna((int) $pengguna['id']),
        ]);
    }

    public function detail(int $id)
    {
        $pengguna = Pengguna::aktif();

        if ($pengguna === null) {
            return redirect()->to('masuk')->with('galat', 'Silakan masuk terlebih dahulu.');
        }

        $pesanan = (new OrderModel())->denganItem($id);

        if ($pesanan === null || (int) $pesanan['user_id'] !== (int) $pengguna['id']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('orders/mine_detail', [
            'judul'   => 'Pesanan ' . $pesanan['order_code'],
            'pesanan' => $pesanan,
        ]);
    }

    public function konfirmasiTerima(int $id)
    {
        $model   = new OrderModel();
        $pesanan = $model->find($id);

        if ($pesanan === null || (int) $pesanan['user_id'] !== (int) \App\Libraries\Pengguna::id()) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'shipped') {
            return redirect()->back()->with('galat', 'Konfirmasi penerimaan hanya tersedia untuk pesanan yang sedang dikirim.');
        }

        $model->update($id, [
            'status'       => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('pesanan-saya/' . $id)->with('sukses', 'Terima kasih, pesanan ditandai selesai.');
    }

    public function unggahBukti(int $id)
    {
        $pengguna = Pengguna::aktif();
        $model    = new OrderModel();
        $pesanan  = $model->find($id);

        if ($pengguna === null || $pesanan === null || (int) $pesanan['user_id'] !== (int) $pengguna['id']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if (! in_array($pesanan['status'], ['pending_payment', 'rejected'], true)) {
            return redirect()->back()->with('galat', 'Bukti pembayaran hanya dapat diunggah sebelum diverifikasi.');
        }

        $berkas = $this->request->getFile('payment_proof');

        if ($berkas === null || ! $berkas->isValid()) {
            return redirect()->back()->with('galat', 'Berkas bukti pembayaran belum dipilih.');
        }

        if (! in_array($berkas->getExtension(), ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->back()->with('galat', 'Bukti pembayaran harus berupa gambar JPG, PNG, atau WEBP.');
        }

        if ($berkas->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('galat', 'Ukuran berkas melebihi dua megabita.');
        }

        $nama = $berkas->getRandomName();
        $berkas->move(FCPATH . 'uploads/proofs', $nama);

        $model->update($id, [
            'payment_proof' => $nama,
            'status'        => 'waiting_verification',
            'note'          => null,
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('pesanan-saya/' . $id)->with('sukses', 'Bukti pembayaran terkirim dan menunggu verifikasi.');
    }
}

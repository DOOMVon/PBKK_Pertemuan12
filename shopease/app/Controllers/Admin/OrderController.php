<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        $model  = new OrderModel();
        $status = trim((string) $this->request->getGet('status'));

        $daftar = $status === ''
            ? $model->dasar()->orderBy('orders.id', 'DESC')->findAll()
            : $model->perStatus([$status]);

        return view('admin/orders/index', [
            'judul'       => 'Verifikasi Pembayaran',
            'pesanan'     => $daftar,
            'statusAktif' => $status,
            'hitung'      => (new OrderModel())->hitungPerStatus(),
        ]);
    }

    public function detail(int $id): string
    {
        $pesanan = (new OrderModel())->denganItem($id);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        return view('admin/orders/detail', [
            'judul'   => 'Pesanan ' . $pesanan['order_code'],
            'pesanan' => $pesanan,
        ]);
    }

    public function verifikasi(int $id)
    {
        $model   = new OrderModel();
        $pesanan = $model->find($id);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'waiting_verification') {
            return redirect()->back()->with('galat', 'Hanya pesanan berstatus menunggu verifikasi yang dapat disetujui.');
        }

        $model->update($id, [
            'status'     => 'paid',
            'note'       => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('admin/pesanan/' . $id)->with('sukses', 'Pembayaran dinyatakan diterima.');
    }

    public function kirim(int $id)
    {
        $model   = new OrderModel();
        $pesanan = $model->find($id);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'paid') {
            return redirect()->back()->with('galat', 'Hanya pesanan yang sudah lunas yang dapat dikirim.');
        }

        $resi = trim((string) $this->request->getPost('tracking_number'));

        if (strlen($resi) < 6) {
            return redirect()->back()->with('galat', 'Nomor resi minimal enam karakter.');
        }

        $model->update($id, [
            'status'          => 'shipped',
            'tracking_number' => $resi,
            'shipped_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('admin/pesanan/' . $id)->with('sukses', 'Pesanan ditandai sedang dikirim dengan resi ' . $resi . '.');
    }

    public function tolak(int $id)
    {
        $model   = new OrderModel();
        $pesanan = $model->find($id);

        if ($pesanan === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] !== 'waiting_verification') {
            return redirect()->back()->with('galat', 'Hanya pesanan berstatus menunggu verifikasi yang dapat ditolak.');
        }

        $alasan = trim((string) $this->request->getPost('note'));

        $model->update($id, [
            'status'     => 'rejected',
            'note'       => $alasan === '' ? 'Bukti pembayaran tidak sesuai.' : $alasan,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('admin/pesanan/' . $id)->with('sukses', 'Pembayaran ditolak dan pembeli dapat mengunggah ulang.');
    }
}

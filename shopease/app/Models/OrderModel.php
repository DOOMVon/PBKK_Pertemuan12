<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_code', 'user_id', 'total', 'shipping_address', 'payment_proof', 'status', 'tracking_number', 'shipped_at', 'completed_at', 'note', 'created_at', 'updated_at'];

    public function buatKode(): string
    {
        $prefiks = 'SE-' . date('Ymd') . '-';

        $terakhir = $this->select('order_code')
            ->like('order_code', $prefiks, 'after')
            ->orderBy('order_code', 'DESC')
            ->first();

        $urutan = $terakhir === null ? 1 : ((int) substr($terakhir['order_code'], -4)) + 1;

        return $prefiks . str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }

    public function dasar()
    {
        return $this->select('orders.*, users.name AS user_name, users.email AS user_email, users.phone AS user_phone')
            ->join('users', 'users.id = orders.user_id', 'left');
    }

    public function perStatus(array $status): array
    {
        return $this->dasar()
            ->whereIn('orders.status', $status)
            ->orderBy('orders.id', 'DESC')
            ->findAll();
    }

    public function milikPengguna(int $userId): array
    {
        return $this->dasar()
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC')
            ->findAll();
    }

    public function denganItem(int $id): ?array
    {
        $pesanan = $this->dasar()->where('orders.id', $id)->first();

        if ($pesanan === null) {
            return null;
        }

        $pesanan['items'] = $this->db->table('order_items')
            ->where('order_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $pesanan;
    }

    public function hitungPerStatus(): array
    {
        $baris = $this->select('status, COUNT(id) AS jumlah')->groupBy('status')->findAll();
        $hasil = [];

        foreach ($baris as $b) {
            $hasil[$b['status']] = (int) $b['jumlah'];
        }

        return $hasil;
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'description', 'created_at'];

    public function denganJumlahProduk(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS jumlah_produk')
            ->join('products', 'products.category_id = categories.id AND products.is_active = 1', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name', 'ASC')
            ->findAll();
    }

    public function dipakai(int $id): int
    {
        return $this->db->table('products')->where('category_id', $id)->countAllResults();
    }
}

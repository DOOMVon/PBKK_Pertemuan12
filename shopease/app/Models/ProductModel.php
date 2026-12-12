<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'category', 'category_id', 'price', 'stock', 'unit', 'description', 'image', 'is_active', 'created_at'];

    public function dasar()
    {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id', 'left');
    }

    public function katalog(?int $kategoriId = null, ?string $cari = null): array
    {
        $builder = $this->dasar()->where('products.is_active', 1);

        if ($kategoriId !== null && $kategoriId > 0) {
            $builder->where('products.category_id', $kategoriId);
        }

        if ($cari !== null && $cari !== '') {
            $builder->groupStart()->like('products.name', $cari)->orLike('products.description', $cari)->groupEnd();
        }

        return $builder->orderBy('products.name', 'ASC')->findAll();
    }

    public function satu(int $id): ?array
    {
        return $this->dasar()->where('products.id', $id)->first();
    }

    public function stokMenipis(int $batas = 10): array
    {
        return $this->where('is_active', 1)
            ->where('stock <=', $batas)
            ->orderBy('stock', 'ASC')
            ->findAll();
    }

    public function jumlahAktif(): int
    {
        return $this->where('is_active', 1)->countAllResults();
    }
}

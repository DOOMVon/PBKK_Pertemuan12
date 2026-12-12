<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'password', 'role', 'phone', 'address', 'created_at'];

    public function perPeran(string $peran): array
    {
        return $this->where('role', $peran)->orderBy('name', 'ASC')->findAll();
    }
}

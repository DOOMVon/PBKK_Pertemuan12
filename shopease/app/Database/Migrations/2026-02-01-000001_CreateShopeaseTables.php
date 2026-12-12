<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShopeaseTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'role'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'customer'],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'address'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'category'    => ['type' => 'VARCHAR', 'constraint' => 60],
            'price'       => ['type' => 'INTEGER'],
            'stock'       => ['type' => 'INTEGER', 'default' => 0],
            'unit'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'unit'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'is_active'   => ['type' => 'INTEGER', 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('category');
        $this->forge->createTable('products');

        $this->forge->addField([
            'id'               => ['type' => 'INTEGER', 'auto_increment' => true],
            'order_code'       => ['type' => 'VARCHAR', 'constraint' => 24],
            'user_id'          => ['type' => 'INTEGER'],
            'total'            => ['type' => 'INTEGER'],
            'shipping_address' => ['type' => 'TEXT'],
            'payment_proof'    => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'status'           => ['type' => 'VARCHAR', 'constraint' => 24, 'default' => 'pending_payment'],
            'tracking_number'  => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'note'             => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_code');
        $this->forge->addKey('user_id');
        $this->forge->addKey('status');
        $this->forge->createTable('orders');

        $this->forge->addField([
            'id'         => ['type' => 'INTEGER', 'auto_increment' => true],
            'order_id'   => ['type' => 'INTEGER'],
            'product_id' => ['type' => 'INTEGER'],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'price'      => ['type' => 'INTEGER'],
            'qty'        => ['type' => 'INTEGER'],
            'subtotal'   => ['type' => 'INTEGER'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->createTable('order_items');
    }

    public function down(): void
    {
        $this->forge->dropTable('order_items', true);
        $this->forge->dropTable('orders', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('users', true);
    }
}

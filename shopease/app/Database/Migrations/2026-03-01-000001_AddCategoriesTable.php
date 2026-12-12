<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCategoriesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'          => ['type' => 'INTEGER', 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 60],
            'description' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('categories');

        $this->forge->addColumn('products', [
            'category_id' => ['type' => 'INTEGER', 'null' => true, 'after' => 'category'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('products', 'category_id');
        $this->forge->dropTable('categories', true);
    }
}

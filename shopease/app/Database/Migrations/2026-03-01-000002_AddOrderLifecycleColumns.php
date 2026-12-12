<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderLifecycleColumns extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('orders', [
            'shipped_at'   => ['type' => 'DATETIME', 'null' => true, 'after' => 'tracking_number'],
            'completed_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'shipped_at'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('orders', 'shipped_at');
        $this->forge->dropColumn('orders', 'completed_at');
    }
}

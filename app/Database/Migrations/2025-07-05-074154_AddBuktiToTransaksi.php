<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBuktiToTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaksi', [
            'bukti' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'no_hp' // letakkan setelah no_hp (opsional)
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', 'bukti');
    }
}

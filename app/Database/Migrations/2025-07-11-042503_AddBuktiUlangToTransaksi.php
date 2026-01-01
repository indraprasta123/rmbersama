<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBuktiUlangToTransaksi extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaksi', [
            'bukti_ulang' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'bukti', // opsional: letakkan setelah kolom 'bukti'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', 'bukti_ulang');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Test extends Migration
{
    public function up()
    {
        $this->forge->addColumn('transaksi', [
            'tanggal_transfer' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'tanggal_pembayaran',
            ]
        ]);
        $this->forge->modifyColumn('transaksi', [
            'tanggal_pembayaran' => ['null' => true],
        ]);
    }

    public function down()
    {
        //
    }
}

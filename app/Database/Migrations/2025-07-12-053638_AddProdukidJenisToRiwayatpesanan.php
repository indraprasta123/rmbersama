<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProdukidJenisToRiwayatpesanan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('riwayatPesanan', [
            'produk_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'after' => 'transaksi_id',
                'null' => true,
            ],
            'jenis' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'after' => 'produk_id',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('riwayatPesanan', ['produk_id', 'jenis']);
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RiwayatPesanan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'auto_increment' => true, 'unsigned' => true],
            'transaksi_id' => ['type' => 'INT', 'unsigned' => true],
            'nama_produk' => ['type' => 'VARCHAR', 'constraint' => 255],
            'foto' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => 'true'],
            'harga' => ['type' => 'INT'],
            'jumlah' => ['type' => 'INT'],
            'subtotal' => ['type' => 'INT'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('riwayatPesanan');
    }

    public function down()
    {
        $this->forge->dropTable('riwayatPesanan');
    }
}


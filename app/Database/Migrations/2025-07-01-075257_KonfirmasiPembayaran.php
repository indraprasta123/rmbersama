<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class KonfirmasiPembayaran extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'transaksi_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'nama_rekening' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'transfer_ke' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'tanggal_transfer' => [
                'type' => 'DATE',
            ],
            'jumlah' => [
                'type' => 'INT',
            ],
            'bukti' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('konfirmasi_pembayaran');
    }

    public function down()
    {
        $this->forge->dropTable('konfirmasi_pembayaran');
    }
}

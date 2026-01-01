<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PaketAqiqah extends Migration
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
            'nama_aqiqah' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'harga_aqiqah' => [
                'type' => 'INT',
                'constraint' => '20',
            ],
            'desc_aqiqah' => [
                'type' => 'TEXT',
                'constraint' => '100',
            ],
            'foto_aqiqah' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('paketAqiqah');
    }

    public function down()
    {
        $this->forge->dropTable('paketAqiqah');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DataDaftarMenu extends Migration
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
            'nama_menu' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'harga' => [
                'type' => 'INT',
                'constraint' => '20',
            ],
            'menu_desc' => [
                'type' => 'TEXT',
                'constraint' => '100',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('daftarMenu');
    }

    public function down()
    {
        $this->forge->dropTable('daftarMenu');
    }
}

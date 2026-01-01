<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MenuMinuman extends Migration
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
            'nama_menuMinuman' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'harga_minuman' => [
                'type' => 'INT',
                'constraint' => '20',
            ],
            'menu_descMinuman' => [
                'type' => 'TEXT',
                'constraint' => '100',
            ],
            'foto_minuman' => [
                'type' => 'VARCHAR',
                'constraint' => 255,

            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('menuMinuman');
    }

    public function down()
    {
        $this->forge->dropTable('menuMinuman');
    }
}
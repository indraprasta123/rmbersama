<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DataCustomer extends Migration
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
            'nama_customer' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'no_hp' => [
                'type' => 'VARCHAR',
                'constraint' => '12',
            ],
            'alamat' => [
                'type' => 'TEXT',
                'constraint' => '100',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('dataCustomer');
    }

    public function down()
    {
        $this->forge->dropTable('dataCustomer');
    }
}

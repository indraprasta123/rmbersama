<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LoginAdmin extends Migration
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
            'username' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'user_nama' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
            ],
            'user_email' => [
                'type' => 'VARCHAR',
                'constraint' => '50',
            ],
            'user_password' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('loginAdmin');
    }

    public function down()
    {
        $this->forge->dropTable('loginAdmin');
    }
}

<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNoHpToUserLogin extends Migration
{
    public function up()
    {
        $this->forge->addColumn('userLogin', [
            'no_hp' => [
                'type' => 'VARCHAR',
                'constraint' => '20',
                'after' => 'email' // letakkan setelah kolom email
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('userLogin', 'no_hp');
    }
}

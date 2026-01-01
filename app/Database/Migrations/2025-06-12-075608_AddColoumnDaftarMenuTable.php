<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddColoumnDaftarMenuTable extends Migration
{
    public function up()
    {
        $kolom = [
            'foto_menu' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'after' => 'menu_desc',

            ]
        ];
        $this->forge->addColumn('daftarMenu', $kolom);
    }

    public function down()
    {
        $this->forge->dropColumn('daftarMenu', 'foto_menu');
    }
}

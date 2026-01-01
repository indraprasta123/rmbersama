<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKategoriToRiwayatPesanan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('riwayatpesanan', [
            'kategori' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'after' => 'produk_id', // bisa disesuaikan posisi kolomnya
                'null' => true
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('riwayatpesanan', 'kategori');
    }
}

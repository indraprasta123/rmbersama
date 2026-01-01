<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStokToAllProdukTables extends Migration
{
    public function up()
    {
        // Tambah kolom stok di tabel daftar_menu
        $this->forge->addColumn('daftarMenu', [
            'stok' => [
                'type' => 'INT',
                'constraint' => 5,
                'default' => 0,
                'after' => 'harga'
            ]
        ]);

        // Tambah kolom stok di tabel menu_minuman
        $this->forge->addColumn('menuMinuman', [
            'stok' => [
                'type' => 'INT',
                'constraint' => 5,
                'default' => 0,
                'after' => 'harga_minuman'
            ]
        ]);

        // Tambah kolom stok di tabel paket_aqiqah
        $this->forge->addColumn('paketAqiqah', [
            'stok' => [
                'type' => 'INT',
                'constraint' => 5,
                'default' => 0,
                'after' => 'harga_aqiqah'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('daftarMenu', 'stok');
        $this->forge->dropColumn('menuMinuman', 'stok');
        $this->forge->dropColumn('paketAqiqah', 'stok');
    }
}

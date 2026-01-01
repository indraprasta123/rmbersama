<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveColoumnPesanan extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('pesanan', 'status');
    }

    public function down()
    {
        //
    }
}

// public function up()
//     {
//         $kolomPesanan = [
//             'customer_id' => [
//                 'type' => 'INT',
//                 'constraint' => '10',
//                 'unsigned' => true
//                 'after' => 'id',
//             ]
//             'tanggal' => [
//                 'type'       => 'DATE',
//                 'null'       => true,
//                 'after'      => 'menu_id', 
//             ],
//             'status' => [
//                 'type'       => 'ENUM',
//                 'constraint' => ['proses','sukses', 'gagal'],
//                 'default'    => 'proses',
//                 'after' => 'tanggal_pesan',
//             ]
//         ];
//         $this->forge->addColumn('pesanan', $kolomPesanan);
//     }

//     public function down()
//     {
//         $this->forge->dropColumn('pesanan', 'foto_menu');
//     }
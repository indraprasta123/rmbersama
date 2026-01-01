<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateTransaksiDanKonfirmasi extends Migration
{
    public function up()
    {

        // Hapus foreign key (bukan index!)
        $this->db->query("ALTER TABLE konfirmasi DROP FOREIGN KEY konfirmasi_transaksi_id_foreign");
    }

    public function down()
    {

        // Tidak perlu restore foreign key jika tidak yakin
    }
}

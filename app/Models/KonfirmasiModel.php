<?php

namespace App\Models;

use CodeIgniter\Model;

class KonfirmasiModel extends Model
{
    protected $table = 'konfirmasi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'transaksi_id',
        'nama_rekening',
        'transfer_ke',
        'tanggal_transfer',
        'jumlah',
        'bukti',
        'created_at'
    ];
    protected $useTimestamps = true;
}

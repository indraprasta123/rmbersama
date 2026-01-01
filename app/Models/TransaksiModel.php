<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id',
        'metode_pembayaran',
        'total_harga',
        'tgl_pembayaran',
        'status',
        'foto_diterima',
        'alamat',
        'no_hp',
        'bukti',
        'bukti_ulang',
        'catatan_admin'

    ];

    protected $useTimestamps = false;

    // Ambil semua transaksi lengkap dengan user dan detailnya
    public function getAllWithRelations($q = null, $status = null, $start = null, $end = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('transaksi.*, userLogin.nama, userLogin.email, userLogin.no_hp, userLogin.alamat as user_alamat');
        $builder->join('userLogin', 'userLogin.id = transaksi.user_id');

        if ($q) {
            $builder->groupStart()
                ->like('userLogin.nama', $q)
                ->orLike('userLogin.no_hp', $q)
                ->orLike('riwayat_pesanan.nama_produk', $q)
                ->groupEnd();
        }

        if ($status) {
            $builder->where('transaksi.status', $status);
        }

        if ($start) {
            $builder->where('tgl_pembayaran >=', $start . ' 00:00:00');
        }

        if ($end) {
            $builder->where('tgl_pembayaran <=', $end . ' 23:59:59');
        }

        $builder->orderBy('tgl_pembayaran', 'DESC');

        $results = $builder->get()->getResultArray();

        // Ambil detail riwayat pesanan untuk setiap transaksi
        $riwayatModel = new \App\Models\RiwayatPesananModel();
        foreach ($results as &$trx) {
            $trx['detail'] = $riwayatModel->where('transaksi_id', $trx['id'])->findAll();
        }

        return $results;
    }

    public function getTransaksiByTanggal($tanggal)
    {
        return $this->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where('DATE(transaksi.tgl_pembayaran)', $tanggal)
            ->orderBy('transaksi.tgl_pembayaran', 'ASC')
            ->findAll();

    }

    public function getTransaksiByBulan($bulan)
    {
        return $this->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where("DATE_FORMAT(tgl_pembayaran, '%Y-%m')", $bulan)
            ->orderBy('tgl_pembayaran', 'ASC')
            ->findAll();
    }


    public function findWithUser($id)
    {
        return $this->select('transaksi.*, userLogin.nama, userLogin.email, userLogin.no_hp, userLogin.alamat as user_alamat')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where('transaksi.id', $id)
            ->first();
    }

}

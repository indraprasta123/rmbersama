<?php
namespace App\Models;
use CodeIgniter\Model;

class LaporanPenjualanModel extends Model
{
    protected $table = 'riwayatPesanan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['transaksi_id', 'nama_produk', 'harga', 'jumlah', 'subtotal', 'user_id', 'tanggal'];

    public function getLaporan($filter = [])
    {
        $builder = $this->db->table('riwayatPesanan r')
            ->select('r.*, t.ongkir, t.tanggal, u.nama as nama_pelanggan')
            ->join('transaksi t', 't.id = r.transaksi_id')
            ->join('userLogin u', 'u.id = t.user_id');

        if (!empty($filter['nama_produk'])) {
            $builder->like('r.nama_produk', $filter['nama_produk']);
        }

        if (!empty($filter['tanggal'])) {
            $builder->where('DATE(t.tanggal)', $filter['tanggal']);
        }

        if (!empty($filter['bulan'])) {
            $builder->where('MONTH(t.tanggal)', $filter['bulan']);
        }

        if (!empty($filter['tahun'])) {
            $builder->where('YEAR(t.tanggal)', $filter['tahun']);
        }

        $builder->orderBy('t.tanggal', 'DESC');

        return $builder->get()->getResultArray();
    }
}

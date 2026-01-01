<?php

namespace App\Models;
use CodeIgniter\Model;

class LaporanStokModel extends Model
{
    protected $table = 'riwayatPesanan';

    // Laporan per hari
    public function getPerHari($tanggal = null)
    {
        $builder = $this->db->table($this->table)
            ->select('nama_produk, SUM(jumlah) as jumlah_keluar, DATE(tgl_pembayaran) as tgl_pembayaran')
            ->join('transaksi t', 'riwayatPesanan.transaksi_id = t.id');

        if ($tanggal) {
            $builder->where('DATE(tgl_pembayaran)', $tanggal);
        }

        return $builder->groupBy('nama_produk, DATE(tgl_pembayaran)')
            ->get()->getResultArray();
    }

    // Laporan per bulan
    // Laporan per bulan
    public function getPerBulan($bulan = null)
    {
        $builder = $this->db->table($this->table)
            ->select('nama_produk, SUM(jumlah) as jumlah_keluar, DATE_FORMAT(tgl_pembayaran, "%Y-%m") as bulan')
            ->join('transaksi t', 'riwayatPesanan.transaksi_id = t.id');

        if ($bulan) {
            $builder->where('MONTH(tgl_pembayaran)', date('m', strtotime($bulan)));
            $builder->where('YEAR(tgl_pembayaran)', date('Y', strtotime($bulan)));
        }

        return $builder->groupBy('nama_produk, DATE_FORMAT(tgl_pembayaran, "%Y-%m")')
            ->get()->getResultArray();
    }


    public function getProdukTerlaris($periode = 'hari', $tanggal = null)
    {
        $builder = $this->db->table('riwayatPesanan rp')
            ->select('rp.produk_id, rp.jenis, 
            IFNULL(SUM(rp.jumlah),0) as total_keluar,
            CASE 
                WHEN rp.jenis="makanan" THEN (SELECT nama_menu FROM daftarMenu WHERE daftarMenu.id=rp.produk_id)
                WHEN rp.jenis="minuman" THEN (SELECT nama_menuMinuman FROM menuMinuman WHERE menuMinuman.id=rp.produk_id)
                WHEN rp.jenis="aqiqah" THEN (SELECT nama_aqiqah FROM paketAqiqah WHERE paketAqiqah.id=rp.produk_id)
                ELSE "-" END as nama_produk')
            ->join('transaksi t', 't.id = rp.transaksi_id')
            ->groupBy('rp.produk_id, rp.jenis')
            ->orderBy('total_keluar', 'DESC')
            ->limit(1);

        if ($periode === 'hari') {
            $tanggal = $tanggal ?: date('Y-m-d'); // default hari ini
            $builder->where('DATE(t.tgl_pembayaran)', $tanggal);
        } elseif ($periode === 'bulan') {
            $bulan = $tanggal ? date('Y-m', strtotime($tanggal)) : date('Y-m');
            $builder->where("DATE_FORMAT(t.tgl_pembayaran, '%Y-%m') =", $bulan);
        }

        $row = $builder->get()->getRowArray();

        return $row ?: [
            'produk_id' => null,
            'jenis' => null,
            'total_keluar' => 0,
            'nama_produk' => '-'
        ];
    }

}

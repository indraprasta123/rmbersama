<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RiwayatPesananModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class LaporanPenjualanController extends BaseController
{
    public function index()
    {
        $riwayatModel = new RiwayatPesananModel();

        $namaProduk = $this->request->getGet('nama_produk');
        $filterTanggal = $this->request->getGet('tanggal');
        $filterBulan = $this->request->getGet('bulan');
        $filterTahun = $this->request->getGet('tahun');

        $builder = $riwayatModel->db->table('riwayatPesanan r');
        $builder->select('r.nama_produk, r.jumlah, r.harga, t.tgl_pembayaran as tanggal, u.nama as nama_customer, t.total_harga');
        $builder->join('transaksi t', 't.id = r.transaksi_id');
        $builder->join('userLogin u', 'u.id = t.user_id');
        $builder->orderBy('t.tgl_pembayaran', 'DESC');

        if ($namaProduk)
            $builder->like('r.nama_produk', $namaProduk);
        if ($filterTanggal)
            $builder->where('DATE(t.tgl_pembayaran)', $filterTanggal);
        if ($filterBulan)
            $builder->where("DATE_FORMAT(t.tgl_pembayaran, '%Y-%m')", $filterBulan);
        if ($filterTahun)
            $builder->where("YEAR(t.tgl_pembayaran)", $filterTahun);

        $laporan = $builder->get()->getResult();

        return view('admin/laporan_penjualan', [
            'laporan' => $laporan,
            'namaProduk' => $namaProduk,
            'filterTanggal' => $filterTanggal,
            'filterBulan' => $filterBulan,
            'filterTahun' => $filterTahun,
        ]);
    }

    // Export Excel
    public function exportExcel()
    {
        $namaProduk = $this->request->getGet('nama_produk');
        $filterTanggal = $this->request->getGet('tanggal');
        $filterBulan = $this->request->getGet('bulan');
        $filterTahun = $this->request->getGet('tahun');

        $riwayatModel = new \App\Models\RiwayatPesananModel();

        $builder = $riwayatModel->db->table('riwayatPesanan r')
            ->select('r.nama_produk, r.jumlah, r.harga, t.tgl_pembayaran as tanggal, u.nama as nama_customer, t.total_harga')
            ->join('transaksi t', 't.id = r.transaksi_id')
            ->join('userLogin u', 'u.id = t.user_id')
            ->orderBy('t.tgl_pembayaran', 'DESC');

        // Filter
        if ($namaProduk)
            $builder->like('r.nama_produk', $namaProduk);
        if ($filterTanggal)
            $builder->where('DATE(t.tgl_pembayaran)', $filterTanggal);
        if ($filterBulan)
            $builder->where("DATE_FORMAT(t.tgl_pembayaran, '%Y-%m')", $filterBulan);
        if ($filterTahun)
            $builder->where("YEAR(t.tgl_pembayaran)", $filterTahun);

        $laporan = $builder->get()->getResult();

        // Proses Excel
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Produk');
        $sheet->setCellValue('C1', 'Jumlah');
        $sheet->setCellValue('D1', 'Harga');
        $sheet->setCellValue('E1', 'Tanggal Penjualan');
        $sheet->setCellValue('F1', 'Nama Customer');
        $sheet->setCellValue('G1', 'Total Pembayaran');

        $rowNum = 2;
        $no = 1;
        foreach ($laporan as $row) {
            $sheet->setCellValue('A' . $rowNum, $no++);
            $sheet->setCellValue('B' . $rowNum, $row->nama_produk);
            $sheet->setCellValue('C' . $rowNum, $row->jumlah);
            $sheet->setCellValue('D' . $rowNum, $row->harga);
            $sheet->setCellValue('E' . $rowNum, $row->tanggal);
            $sheet->setCellValue('F' . $rowNum, $row->nama_customer);
            $sheet->setCellValue('G' . $rowNum, $row->total_harga);
            $rowNum++;
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'laporan_penjualan.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function exportPDF()
    {
        $namaProduk = $this->request->getGet('nama_produk');
        $filterTanggal = $this->request->getGet('tanggal');
        $filterBulan = $this->request->getGet('bulan');
        $filterTahun = $this->request->getGet('tahun');

        $riwayatModel = new \App\Models\RiwayatPesananModel();

        $builder = $riwayatModel->db->table('riwayatPesanan r')
            ->select('r.nama_produk, r.jumlah, r.harga, t.tgl_pembayaran as tanggal, u.nama as nama_customer, t.total_harga')
            ->join('transaksi t', 't.id = r.transaksi_id')
            ->join('userLogin u', 'u.id = t.user_id')
            ->orderBy('t.tgl_pembayaran', 'DESC');

        // Filter
        if ($namaProduk)
            $builder->like('r.nama_produk', $namaProduk);
        if ($filterTanggal)
            $builder->where('DATE(t.tgl_pembayaran)', $filterTanggal);
        if ($filterBulan)
            $builder->where("DATE_FORMAT(t.tgl_pembayaran, '%Y-%m')", $filterBulan);
        if ($filterTahun)
            $builder->where("YEAR(t.tgl_pembayaran)", $filterTahun);

        $laporan = $builder->get()->getResult();

        $html = view('admin/laporan_penjualan_pdf', ['laporan' => $laporan]);
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_penjualan.pdf', ['Attachment' => true]);
        exit;
    }

}

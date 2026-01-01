<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanStokModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class LaporanStokController extends BaseController
{
    protected $laporanModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanStokModel();
    }

    public function index()
    {
        $tanggal = $this->request->getGet('tanggal');
        $bulan = $this->request->getGet('bulan');

        $laporanHari = $this->laporanModel->getPerHari($tanggal);
        $laporanBulan = $this->laporanModel->getPerBulan($bulan);

        $produkTerlarisHari = $this->laporanModel->getProdukTerlaris('hari', $tanggal ?? date('Y-m-d'));
        $produkTerlarisBulan = $this->laporanModel->getProdukTerlaris('bulan', $bulan ? $bulan . '-01' : date('Y-m-01'));

        $data = [
            'title' => 'Laporan Stok',
            'tanggal' => $tanggal,
            'bulan' => $bulan,
            'laporanHari' => $laporanHari,
            'laporanBulan' => $laporanBulan,
            'produkTerlarisHari' => $produkTerlarisHari,
            'produkTerlarisBulan' => $produkTerlarisBulan
        ];

        return view('admin/laporan_stok', $data);
    }

    public function exportExcel()
    {
        $tanggal = $this->request->getGet('tanggal');
        $bulan = $this->request->getGet('bulan');

        $laporanHari = $this->laporanModel->getPerHari($tanggal);
        $laporanBulan = $this->laporanModel->getPerBulan($bulan);

        $produkTerlarisHari = $this->laporanModel->getProdukTerlaris('hari', $tanggal ?? date('Y-m-d'));
        $produkTerlarisBulan = $this->laporanModel->getProdukTerlaris('bulan', $bulan ? $bulan . '-01' : date('Y-m-01'));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Nama bulan Indo
        $bulanMap = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        // ======== Data Per Hari ========
        $sheet->setCellValue('A1', 'Laporan Per Hari');
        $sheet->setCellValue('A2', 'Nama Produk');
        $sheet->setCellValue('B2', 'Jumlah Keluar');
        $sheet->setCellValue('C2', 'Tanggal');

        $row = 3;
        foreach ($laporanHari as $item) {
            $sheet->setCellValue('A' . $row, $item['nama_produk']);
            $sheet->setCellValue('B' . $row, $item['jumlah_keluar']);
            $sheet->setCellValue('C' . $row, $item['tgl_pembayaran']);
            $row++;
        }

        // ======== Data Per Bulan ========
        $row += 2;
        $sheet->setCellValue('A' . $row, 'Laporan Per Bulan');
        $row++;
        $sheet->setCellValue('A' . $row, 'Nama Produk');
        $sheet->setCellValue('B' . $row, 'Jumlah Keluar');
        $sheet->setCellValue('C' . $row, 'Bulan');
        $row++;

        foreach ($laporanBulan as $item) {
            $bulanNum = (int) $item['bulan'];
            $namaBulan = $bulanMap[$bulanNum] ?? $item['bulan'];

            $sheet->setCellValue('A' . $row, $item['nama_produk']);
            $sheet->setCellValue('B' . $row, $item['jumlah_keluar']);
            $sheet->setCellValue('C' . $row, $namaBulan);
            $row++;
        }

        // ======== Produk Terlaris ========
        $row += 2;
        $sheet->setCellValue('A' . $row, 'Produk Terlaris Hari Ini');
        $sheet->setCellValue('B' . $row, $produkTerlarisHari['nama_produk'] ?? '-');
        $sheet->setCellValue('C' . $row, $produkTerlarisHari['total_keluar'] ?? 0);

        $row++;
        $sheet->setCellValue('A' . $row, 'Produk Terlaris Bulan Ini');
        $sheet->setCellValue('B' . $row, $produkTerlarisBulan['nama_produk'] ?? '-');
        $sheet->setCellValue('C' . $row, $produkTerlarisBulan['total_keluar'] ?? 0);

        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_stok_' . date('Ymd') . '.xlsx';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit();
    }

    public function exportPdf()
    {
        $tanggal = $this->request->getGet('tanggal');
        $bulan = $this->request->getGet('bulan');

        $laporanHari = $this->laporanModel->getPerHari($tanggal);
        $laporanBulan = $this->laporanModel->getPerBulan($bulan);

        $produkTerlarisHari = $this->laporanModel->getProdukTerlaris('hari', $tanggal ?? date('Y-m-d'));
        $produkTerlarisBulan = $this->laporanModel->getProdukTerlaris('bulan', $bulan ? $bulan . '-01' : date('Y-m-01'));

        $bulanMap = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        foreach ($laporanBulan as &$item) {
            $bulanNum = (int) $item['bulan'];
            $item['bulan'] = $bulanMap[$bulanNum] ?? $item['bulan'];
        }

        $dompdf = new Dompdf();
        $html = view('admin/laporan_stok_pdf', [
            'laporanHari' => $laporanHari,
            'laporanBulan' => $laporanBulan,
            'produkTerlarisHari' => $produkTerlarisHari,
            'produkTerlarisBulan' => $produkTerlarisBulan
        ]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_stok_' . date('Ymd') . '.pdf');
    }
}

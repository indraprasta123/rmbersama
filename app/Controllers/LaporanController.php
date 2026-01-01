<?php

namespace App\Controllers;
use App\Models\TransaksiModel;
use App\Controllers\BaseController;
use App\Libraries\PdfGenerator;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class LaporanController extends BaseController
{
    public function detail()
    {
        $tanggal = $this->request->getGet('tanggal');

        if (!$tanggal) {
            return redirect()->to('/transaksiAdmin')->with('swal_error', 'Tanggal tidak ditemukan.');
        }

        $transaksiModel = new TransaksiModel();
        $transaksis = $transaksiModel->getTransaksiByTanggal($tanggal);

        return view('laporan/detail_transaksi', [
            'tanggal' => $tanggal,
            'transaksis' => $transaksis
        ]);
    }

    public function detailPerTanggal()
    {
        $tanggal = $this->request->getGet('tanggal');

        if (!$tanggal) {
            return redirect()->back()->with('swal_error', 'Tanggal tidak valid');
        }

        $model = new TransaksiModel();

        $transaksis = $model->select('transaksi.*, users.nama')
            ->join('users', 'users.id = transaksi.user_id')
            ->where('DATE(tgl_pembayaran)', $tanggal)
            ->where('status', 'sukses')
            ->orderBy('tgl_pembayaran', 'DESC')
            ->findAll();

        return view('laporan/detail_transaksi_per_tanggal', [
            'tanggal' => $tanggal,
            'transaksis' => $transaksis
        ]);
    }
    public function detailPerBulan()
    {
        $bulan = $this->request->getGet('bulan');

        if (!$bulan) {
            return redirect()->back()->with('swal_error', 'Bulan tidak valid');
        }

        $model = new TransaksiModel();

        $transaksis = $model->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where("DATE_FORMAT(tgl_pembayaran, '%Y-%m')", $bulan)
            ->where('status', 'sukses')
            ->orderBy('tgl_pembayaran', 'DESC')
            ->findAll();

        return view('laporan/detail_transaksi_per_bulan', [
            'bulan' => $bulan,
            'transaksis' => $transaksis
        ]);
    }

    public function rekapPerHari()
    {
        $model = new TransaksiModel();

        $rekap = $model->select("DATE(tgl_pembayaran) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("DATE(tgl_pembayaran)")
            ->orderBy("tanggal", "DESC")
            ->paginate(10, 'rekapHarian'); // Gunakan alias 'rekapHarian'

        return view('laporan/rekap_penjualan_harian', [
            'rekapHarian' => $rekap,
            'pager' => $model->pager
        ]);
    }
    public function cetakPdf()
    {
        $model = new TransaksiModel();
        $rekap = $model->select("DATE(tgl_pembayaran) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("DATE(tgl_pembayaran)")
            ->orderBy("tanggal", "DESC")
            ->findAll();

        $html = view('laporan/pdf_harian', ['rekapHarian' => $rekap]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan_penjualan_harian.pdf", ['Attachment' => false]);
    }


    public function exportPDF()
    {
        $model = new TransaksiModel();
        $data['rekapHarian'] = $model->select("DATE(tgl_pembayaran) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("DATE(tgl_pembayaran)")
            ->orderBy("tanggal", "DESC")
            ->findAll();

        $html = view('laporan/pdf_rekap_penjualan', $data);

        $pdf = new PdfGenerator();
        $pdf->generate($html, 'rekap_penjualan_harian');
    }

    public function exportExcel()
    {
        $model = new TransaksiModel();
        $rekap = $model->select("DATE(tgl_pembayaran) as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("DATE(tgl_pembayaran)")
            ->orderBy("tanggal", "DESC")
            ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Tanggal');
        $sheet->setCellValue('C1', 'Jumlah Transaksi');
        $sheet->setCellValue('D1', 'Total Penjualan');

        $no = 1;
        $row = 2;
        foreach ($rekap as $r) {
            $sheet->setCellValue("A$row", $no++);
            $sheet->setCellValue("B$row", $r->tanggal);
            $sheet->setCellValue("C$row", $r->jumlah_transaksi);
            $sheet->setCellValue("D$row", $r->total_penjualan);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'laporan_penjualan_harian.xlsx';

        // Output ke browser
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
    public function rekapBulanan()
    {
        $model = new TransaksiModel();

        $rekap = $model->select("DATE_FORMAT(tgl_pembayaran, '%Y-%m') as bulan, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("DATE_FORMAT(tgl_pembayaran, '%Y-%m')")
            ->orderBy('bulan', 'DESC')
            ->findAll();

        return view('laporan/rekap_penjualan_bulanan', ['rekap' => $rekap]);
    }

    public function rekapTahunan()
    {
        $model = new TransaksiModel();

        $rekap = $model->select("YEAR(tgl_pembayaran) as tahun, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("YEAR(tgl_pembayaran)")
            ->orderBy('tahun', 'DESC')
            ->findAll();

        return view('laporan/rekap_penjualan_tahunan', ['rekap' => $rekap]);
    }
    public function cetakDetailBulanPDF()
    {
        $bulan = $this->request->getGet('bulan');

        $model = new TransaksiModel();
        $transaksis = $model->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where("DATE_FORMAT(tgl_pembayaran, '%Y-%m')", $bulan)
            ->where('status', 'sukses')
            ->orderBy('tgl_pembayaran', 'ASC')
            ->findAll();

        $html = view('laporan/pdf/detail_transaksi_per_bulan_pdf', [
            'transaksis' => $transaksis,
            'bulan' => $bulan
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("laporan-transaksi-$bulan.pdf", ['Attachment' => false]);
    }


    public function exportDetailBulanExcel()
    {
        $bulan = $this->request->getGet('bulan');

        $model = new TransaksiModel();
        $transaksis = $model->select('transaksi.*, userLogin.nama')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where("DATE_FORMAT(tgl_pembayaran, '%Y-%m')", $bulan)
            ->where('status', 'sukses')
            ->orderBy('tgl_pembayaran', 'ASC')
            ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama Customer');
        $sheet->setCellValue('C1', 'Metode');
        $sheet->setCellValue('D1', 'Total');
        $sheet->setCellValue('E1', 'Status');

        $row = 2;
        $no = 1;
        foreach ($transaksis as $t) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $t->nama);
            $sheet->setCellValue('C' . $row, strtoupper($t->metode_pembayaran));
            $sheet->setCellValue('D' . $row, $t->total_harga);
            $sheet->setCellValue('E' . $row, ucfirst($t->status));
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = "laporan-transaksi-$bulan.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    public function exportRekapTahunanPDF()
    {
        $model = new \App\Models\TransaksiModel();

        $rekap = $model->select("YEAR(tgl_pembayaran) as tahun, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("YEAR(tgl_pembayaran)")
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $html = view('laporan/pdf/rekap_penjualan_tahunan_pdf', ['rekap' => $rekap]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('rekap_penjualan_tahunan.pdf', ['Attachment' => false]);
    }

    public function exportRekapTahunanExcel()
    {
        $model = new \App\Models\TransaksiModel();

        $rekap = $model->select("YEAR(tgl_pembayaran) as tahun, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_penjualan")
            ->where('status', 'sukses')
            ->groupBy("YEAR(tgl_pembayaran)")
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Tahun');
        $sheet->setCellValue('C1', 'Jumlah Transaksi');
        $sheet->setCellValue('D1', 'Total Penjualan');

        $row = 2;
        $no = 1;
        foreach ($rekap as $r) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $r['tahun']);
            $sheet->setCellValue('C' . $row, $r['jumlah_transaksi']);
            $sheet->setCellValue('D' . $row, $r['total_penjualan']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'rekap_penjualan_tahunan.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        $writer->save('php://output');
        exit;
    }
}



<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\RiwayatPesananModel;

class PesananController extends BaseController
{
    public function __construct()
    {
        if (!session()->get('login')) {
            redirect()->to('/login')->with('eror', 'harus login duluu')->send();
            exit;
        }
    }
    public function index()
    {
        $q = $this->request->getGet('q');
        $status = $this->request->getGet('status');
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');

        $transaksiModel = new TransaksiModel();
        $listTransaksi = $transaksiModel->getAllWithRelations($q, $status, $start, $end);

        return view('admin/pesanan', [
            'listTransaksi' => $listTransaksi,
            'q' => $q,
            'status' => $status,
            'start' => $start,
            'end' => $end
        ]);
    }

    public function detail($id)
    {
        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        $transaksi = $transaksiModel->findWithUser($id);
        $detail = $riwayatModel->getByTransaksi($id);

        return view('admin/detail_pesanan', [
            'transaksi' => $transaksi,
            'detail' => $detail
        ]);
    }
}

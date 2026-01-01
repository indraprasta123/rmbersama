<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\RiwayatPesananModel;

class RiwayatController extends BaseController
{
    public function index()
    {

        $session = session();
        $userId = $session->get('id_user');

        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        // Ambil semua transaksi dalam bentuk objek, lalu ubah ke array
        $listTransaksiObj = $transaksiModel

            ->where('user_id', $userId)
            ->orderBy('tgl_pembayaran', 'DESC')
            ->findAll();

        // Konversi ke array
        $listTransaksi = array_map(fn($row) => (array) $row, $listTransaksiObj);

        // Tambahkan produk riwayat ke masing-masing transaksi
        foreach ($listTransaksi as &$transaksi) {
            $riwayat = $riwayatModel->where('transaksi_id', $transaksi['id'])->findAll();
            $transaksi['produk'] = $riwayat;
        }
        // echo '<pre>';
        // print_r($listTransaksi);
        // exit;

        return view('homeUser/riwayatPesanan', [
            'listTransaksi' => $listTransaksi
        ]);
    }
    public function cetak($id)
    {
        $session = session();
        $userId = $session->get('id_user');

        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        $transaksi = $transaksiModel
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->select('transaksi.*, userLogin.nama, userLogin.alamat')
            ->where('transaksi.user_id', $userId)
            ->where('transaksi.id', $id)
            ->first();

        if (!$transaksi) {
            return redirect()->to('/riwayat')->with('error', 'Data tidak ditemukan.');
        }

        $riwayat = $riwayatModel->where('transaksi_id', $id)->findAll();

        return view('homeUser/invoice', [
            'transaksi' => $transaksi,
            'riwayat' => $riwayat
        ]);
    }

}

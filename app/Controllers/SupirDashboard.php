<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\RiwayatPesananModel;

class SupirDashboard extends BaseController
{
    public function __construct()
    {
        // Cek login supir
        if (!session()->get('supir_login')) {
            // redirect pakai return supaya lebih clean
            redirect()->to('/supir/login')->send();
            exit;
        }
    }

    public function index()
    {
        $transaksiModel = new TransaksiModel();

        // Tampilkan pesanan pending + join userLogin
        $listTransaksi = $transaksiModel
            ->select('transaksi.*, userLogin.nama as nama_pelanggan, userLogin.no_hp as no_hp_pelanggan, userLogin.alamat as alamat_pelanggan')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where('transaksi.status', 'pending')
            ->findAll();

        return view('supir/dashboard', [
            'listTransaksi' => $listTransaksi
        ]);
    }

    public function detail($id)
    {
        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        // Ambil data transaksi + join userLogin
        $transaksi = $transaksiModel
            ->select('transaksi.*, userLogin.nama as nama_pelanggan, userLogin.no_hp as no_hp_pelanggan, userLogin.alamat as alamat_pelanggan')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->where('transaksi.id', $id)
            ->first();

        if (!$transaksi) {
            return redirect()->to('/supir/dashboard')->with('error', 'Pesanan tidak ditemukan');
        }

        $detail = $riwayatModel->getByTransaksi($id);

        return view('supir/detail_pesanan', [
            'transaksi' => $transaksi,
            'detail' => $detail
        ]);
    }

    public function uploadFoto($id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($id);

        if (!$transaksi) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan');
        }

        $foto = $this->request->getFile('foto_diterima');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/bukti/', $newName);

            // Update status & simpan bukti
            $transaksiModel->update($id, [
                'foto_diterima' => $newName,
                'status' => 'sukses'
            ]);
        }

        return redirect()->to('/supir/dashboard')->with('success', 'Foto bukti berhasil diupload');
    }
}

<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KonfirmasiController extends BaseController
{
    public function formUlang($id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($id);

        if (!$transaksi || $transaksi->user_id != session()->get('id_user')) {
            return redirect()->to('/riwayat')->with('swal_error', 'Data tidak valid.');
        }

        return view('homeUser/formKonfirmasiUlang', ['transaksi' => $transaksi]);
    }

    public function uploadUlang($id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($id);

        if (!$transaksi || $transaksi->user_id != session()->get('id_user')) {
            return redirect()->to('/riwayat')->with('swal_error', 'Data tidak ditemukan.');
        }

        $file = $this->request->getFile('bukti_ulang');
        if ($file->isValid() && !$file->hasMoved()) {
            $namaBaru = $file->getRandomName();
            $file->move('uploads/bukti_transfer/', $namaBaru);

            $transaksiModel->update($id, [
                'bukti_ulang' => $namaBaru,
                'status' => 'pending',
                'catatan_admin' => null, // reset catatan
            ]);

            return redirect()->to('/riwayat')->with('swal_success', 'Bukti kekurangan berhasil diupload.');
        }

        return redirect()->back()->with('swal_error', 'Gagal upload bukti.');
    }
}

<?php

namespace App\Controllers;

use App\Models\KecamatanModel;
use App\Models\DesaModel;
use App\Models\KeranjangModel;
use App\Controllers\BaseController;

class PengirimanController extends BaseController
{
    public function index()
    {
        // Pastikan user sudah login
        if (!session()->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $kecamatanModel = new KecamatanModel();
        $keranjangModel = new KeranjangModel();

        $userId = session()->get('id_user');
        $keranjang = $keranjangModel->where('user_id', $userId)->findAll();

        // Hitung total harga produk
        $total = 0;
        foreach ($keranjang as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $data = [
            'kecamatan' => $kecamatanModel->findAll(),
            'total' => $total
        ];

        return view('homeUser/pengiriman', $data);
    }

    // Ambil data desa sesuai kecamatan
    public function desa($kecamatan_id)
    {
        $desaModel = new DesaModel();
        $desa = $desaModel->where('kecamatan_id', $kecamatan_id)->findAll();

        return $this->response->setJSON($desa);
    }

    // Simpan form pengiriman ke session
    public function simpan()
    {
        $session = session();

        $session->set('pengiriman', [
            'nama' => $this->request->getPost('nama'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'kecamatan_id' => $this->request->getPost('kecamatan_id'),
            'desa_id' => $this->request->getPost('desa_id'),
            'ongkir' => $this->request->getPost('ongkir'),
            'latitude' => $this->request->getPost('latitude'),
            'longitude' => $this->request->getPost('longitude'),
        ]);

        // Setelah data tersimpan, arahkan ke halaman payment
        return redirect()->to('/payment');
    }
}

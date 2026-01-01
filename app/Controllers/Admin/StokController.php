<?php

namespace App\Controllers\Admin;
use App\Models\DaftarMenuModel;
use App\Models\MenuMinumanModel;
use App\Models\PaketAqiqahModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class StokController extends BaseController
{
    protected $daftarMenuModel;
    protected $menuMinumanModel;
    protected $aqiqahModel;

    public function __construct()
    {
        $this->daftarMenuModel = new DaftarMenuModel();
        $this->menuMinumanModel = new MenuMinumanModel();
        $this->aqiqahModel = new PaketAqiqahModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Stok Produk',
            'daftarMenu' => $this->daftarMenuModel->findAll(),
            'menuMinuman' => $this->menuMinumanModel->findAll(),
            'paketAqiqah' => $this->aqiqahModel->findAll()
        ];

        return view('admin/dataStok', $data);
    }

    public function update()
    {
        $jenis = $this->request->getPost('jenis');
        $id = $this->request->getPost('id');
        $stok = $this->request->getPost('stok');

        if ($jenis === 'makanan') {
            $produk = $this->daftarMenuModel->find($id);
            if ($produk) {
                $produk->stok = $stok;
                $this->daftarMenuModel->update($id, ['stok' => $produk->stok]);
            }
        } elseif ($jenis === 'minuman') {
            $produk = $this->menuMinumanModel->find($id);
            if ($produk) {
                $produk->stok = $stok;
                $this->menuMinumanModel->update($id, ['stok' => $produk->stok]);
            }
        } elseif ($jenis === 'aqiqah') {
            $produk = $this->aqiqahModel->find($id);
            if ($produk) {
                $produk->stok = $stok;
                $this->aqiqahModel->update($id, ['stok' => $produk->stok]);
            }
        }
        // dd($this->request->getPost());
        return redirect()->back()->with('sukses', 'Stok berhasil diperbarui.');
    }

}

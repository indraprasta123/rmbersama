<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KonfirmasiModel;
use App\Models\RiwayatPesananModel;
use App\Models\DaftarMenuModel;
use App\Models\MenuMinumanModel;
use App\Models\PaketAqiqahModel;
use App\Models\TransaksiModel;
use App\Models\UserLoginModel;

class AdminTransaksiController extends BaseController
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
        $transaksiModel = new TransaksiModel();
        $konfirmasiModel = new KonfirmasiModel();
        $userModel = new UserLoginModel();

        // Ambil keyword & status dari query string (GET)
        $keyword = $this->request->getGet('keyword');
        $status = $this->request->getGet('status');

        // Query builder dasar
        $builder = $transaksiModel
            ->select('transaksi.*, userLogin.nama, konfirmasi.nama_rekening, konfirmasi.transfer_ke, konfirmasi.tanggal_transfer, konfirmasi.bukti')
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->join('konfirmasi', 'konfirmasi.transaksi_id = transaksi.id', 'left');

        if (!empty($keyword)) {
            $builder->like('userLogin.nama', $keyword);
        }

        if (!empty($status)) {
            $builder->where('transaksi.status', $status);
        }

        $data = [
            'transaksis' => $builder->orderBy('transaksi.id', 'DESC')->paginate(10),
            'pager' => $transaksiModel->pager,
            'keyword' => $keyword,
            'status' => $status
        ];

        return view('transaksiAdmin/index', $data);
    }
    public function uploadBukti($id)
    {
        $file = $this->request->getFile('bukti');

        if ($file->isValid() && !$file->hasMoved()) {
            $namaBukti = $file->getRandomName();
            $file->move('uploads/bukti_transfer', $namaBukti);

            $konfirmasiModel = new KonfirmasiModel();

            $existing = $konfirmasiModel->where('transaksi_id', $id)->first();

            if ($existing) {
                $konfirmasiModel->update($existing['id'], ['bukti' => $namaBukti]);
            } else {
                $konfirmasiModel->insert([
                    'transaksi_id' => $id,
                    'nama_rekening' => '-',
                    'transfer_ke' => '-',
                    'tanggal_transfer' => date('Y-m-d'),
                    'jumlah' => 0,
                    'bukti' => $namaBukti
                ]);
            }
        }

        return redirect()->to('/transaksiAdmin')->with('success', 'Bukti berhasil diupload.');
    }

    // ubah status (AJAX / POST sederhana)
    public function ubahStatus($id)
    {
        $status = $this->request->getPost('status');
        $catatan = $this->request->getPost('catatan_admin');

        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        $makananModel = new DaftarMenuModel();
        $minumanModel = new MenuMinumanModel();
        $aqiqahModel = new PaketAqiqahModel();

        $transaksi = $transaksiModel->find($id);

        if (!$transaksi) {
            return redirect()->back()->with('swal_error', 'Transaksi tidak ditemukan.');
        }

        // Update status dan catatan
        $transaksiModel->update($id, [
            'status' => $status,
            'catatan_admin' => $catatan
        ]);

        // Jika status sukses, kurangi stok produk
        if ($status === 'sukses') {
            $items = $riwayatModel->where('transaksi_id', $id)->findAll();
            foreach ($items as $item) {
                $produkId = $item->produk_id;
                $jumlah = (int) $item->jumlah;
                $kategori = $item->kategori;

                // Lewati jika produkId kosong
                if (empty($produkId) || empty($kategori)) {
                    continue;
                }

                if ($kategori === 'makanan') {
                    $produk = $makananModel->find($produkId);
                    if ($produk && isset($produk->stok)) {
                        $stokAwal = (int) $produk->stok;
                        $sisaStok = max(0, $stokAwal - $jumlah);
                        $makananModel->update($produkId, ['stok' => $sisaStok]);
                    }
                } elseif ($kategori === 'minuman') {
                    $produk = $minumanModel->find($produkId);
                    if ($produk && isset($produk->stok)) {
                        $stokAwal = (int) $produk->stok;
                        $sisaStok = max(0, $stokAwal - $jumlah);
                        $minumanModel->update($produkId, ['stok' => $sisaStok]);
                    }
                } elseif ($kategori === 'aqiqah') {
                    $produk = $aqiqahModel->find($produkId);
                    if ($produk && isset($produk->stok)) {
                        $stokAwal = (int) $produk->stok;
                        $sisaStok = max(0, $stokAwal - $jumlah);
                        $aqiqahModel->update($produkId, ['stok' => $sisaStok]);
                    }
                }
            }
        }

        return redirect()->to('/transaksiAdmin')->with('swal_success', 'Status berhasil diubah.');
    }
    public function cetak($id)
    {
        $transaksiModel = new TransaksiModel();
        $riwayatModel = new RiwayatPesananModel();

        $transaksi = $transaksiModel
            ->join('userLogin', 'userLogin.id = transaksi.user_id')
            ->select('transaksi.*, userLogin.nama, userLogin.alamat')
            ->where('transaksi.id', $id)
            ->first();

        if (!$transaksi) {
            return redirect()->to('/transaksiAdmin')->with('swal_error', 'Transaksi tidak ditemukan.');
        }

        $riwayat = $riwayatModel->where('transaksi_id', $id)->findAll();

        return view('transaksiAdmin/invoice', [
            'transaksi' => $transaksi,
            'riwayat' => $riwayat
        ]);
    }

}

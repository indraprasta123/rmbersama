<?php

namespace App\Controllers;

use App\Models\KeranjangModel;
use App\Controllers\BaseController;

class CheckoutController extends BaseController
{
    public function checkout()
    {
        if (!session()->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $userId = session()->get('id_user');
        $keranjangModel = new KeranjangModel();
        $keranjang = $keranjangModel->where('user_id', $userId)->findAll();

        return view('homeUser/checkout', ['keranjang' => $keranjang]);
    }

    public function jumlahItemKeranjang()
    {
        $userId = session()->get('id_user');
        $keranjangModel = new KeranjangModel();
        $jumlah = $keranjangModel->where('user_id', $userId)->countAllResults();

        return $this->response->setJSON(['jumlah' => $jumlah]);
    }

    public function jumlahKeranjang()
    {
        $userId = session()->get('id_user');
        $keranjangModel = new KeranjangModel();
        $jumlah = $keranjangModel->where('user_id', $userId)->countAllResults();

        return $this->response->setJSON(['jumlah' => $jumlah]);
    }

    public function tambahKeKeranjang()
    {
        $userId = session()->get('id_user');

        if (!$userId) {
            return $this->response->setJSON(['status' => 'unauthorized']);
        }

        $produkId = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $harga = $this->request->getPost('harga');
        $foto = $this->request->getPost('foto');
        $jenis = $this->request->getPost('jenis');

        if (!$produkId || !$jenis) {
            return $this->response->setJSON(['status' => 'invalid']);
        }

        $keranjangModel = new KeranjangModel();
        $existingItem = $keranjangModel->where('user_id', $userId)
            ->where('produk_id', $produkId)
            ->where('jenis', $jenis)
            ->first();

        if ($existingItem) {
            $keranjangModel->update($existingItem['id'], [
                'jumlah' => $existingItem['jumlah'] + 1
            ]);
        } else {
            $keranjangModel->insert([
                'user_id' => $userId,
                'produk_id' => $produkId,
                'nama_produk' => $nama,
                'harga' => $harga,
                'foto' => $foto,
                'jenis' => $jenis,
                'jumlah' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function hapusItem($id)
    {
        $userId = session()->get('id_user');
        $keranjangModel = new KeranjangModel();

        $item = $keranjangModel->find($id);
        if ($item && $item['user_id'] == $userId) {
            $keranjangModel->delete($id);
            return redirect()->to('/homeUser/checkout')->with('success', 'Item berhasil dihapus');
        }

        return redirect()->to('/homeUser/checkout')->with('error', 'Akses tidak diizinkan');
    }

    public function updateJumlah()
    {
        $keranjangModel = new KeranjangModel();
        $id = $this->request->getPost('id');
        $jumlah = $this->request->getPost('jumlah');

        if ($id && $jumlah && $jumlah > 0) {
            $keranjangModel->update($id, ['jumlah' => $jumlah]);
        }

        return redirect()->to('/homeUser/checkout')->with('success', 'Jumlah berhasil diperbarui');
    }

    public function updateJumlahAjax()
    {
        $keranjangModel = new KeranjangModel();
        $id = $this->request->getPost('id');
        $jumlah = $this->request->getPost('jumlah');
        $userId = session()->get('id_user');

        $item = $keranjangModel->find($id);

        if ($item && $item['user_id'] == $userId && $jumlah > 0) {
            $keranjangModel->update($id, ['jumlah' => $jumlah]);
            return $this->response->setJSON(['status' => 'ok']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }
    public function simpanTransaksi()
    {
        $session = session();
        if (!$session->get('loginUser')) {
            log_message('debug', '[Transaksi] User belum login, redirect ke loginUser.');
            return redirect()->to('/loginUser');
        }

        $userId = $session->get('id_user');
        $metode = $this->request->getPost('metode_pembayaran');
        $alamat = $this->request->getPost('alamat');
        $no_hp = $this->request->getPost('no_hp');

        log_message('debug', "[Transaksi] Mulai simpan transaksi. User ID=$userId, Metode=$metode, Alamat=$alamat, No HP=$no_hp");

        $keranjangModel = new KeranjangModel();
        $keranjang = $keranjangModel->where('user_id', $userId)->findAll();

        if (empty($keranjang)) {
            log_message('debug', "[Transaksi] Keranjang kosong untuk user ID $userId");
            return redirect()->to('/homeUser/checkout')->with('error', 'Keranjang Anda kosong');
        }

        $total = 0;
        foreach ($keranjang as $item) {
            $subtotal = $item['harga'] * $item['jumlah'];
            $total += $subtotal;
            log_message('debug', "[Transaksi] Item: {$item['nama_produk']} | Harga: {$item['harga']} | Jumlah: {$item['jumlah']} | Subtotal: $subtotal");
        }

        $transaksiModel = new \App\Models\TransaksiModel();
        $transaksiModel->save([
            'user_id' => $userId,
            'metode_pembayaran' => $metode,
            'total_harga' => $total,
            'tgl_pembayaran' => date('Y-m-d H:i:s'),
            'status' => ($metode == 'cod') ? 'sukses' : 'pending',
            'alamat' => $alamat,
            'no_hp' => $no_hp,
        ]);

        $transaksiId = $transaksiModel->insertID();
        log_message('debug', "[Transaksi] Transaksi berhasil disimpan dengan ID: $transaksiId");

        // Simpan ke riwayat pesanan
        $riwayatModel = new \App\Models\RiwayatPesananModel();
        foreach ($keranjang as $item) {
            $riwayatModel->insert([
                'transaksi_id' => $transaksiId,
                'produk_id' => $item['produk_id'],
                'jenis' => $item['jenis'],
                'nama_produk' => $item['nama_produk'],
                'foto' => $item['foto'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['harga'] * $item['jumlah'],
            ]);
            log_message('debug', "[RiwayatPesanan] Simpan item {$item['nama_produk']} ke riwayat transaksi ID $transaksiId");
        }

        // ==== KURANGI STOK PRODUK ====
        $daftarMenuModel = new \App\Models\DaftarMenuModel();
        $menuMinumanModel = new \App\Models\MenuMinumanModel();
        $aqiqahModel = new \App\Models\PaketAqiqahModel();

        foreach ($keranjang as $item) {
            $jenis = $item['jenis'];
            $produkId = $item['produk_id'];
            $jumlahBeli = $item['jumlah'];

            if ($jenis === 'makanan') {
                $produk = $daftarMenuModel->find($produkId);
                log_message('debug', "[Makanan] ID=$produkId, Stok=" . ($produk->stok ?? 'null') . ", Jumlah Beli=$jumlahBeli");
                if ($produk && $produk->stok >= $jumlahBeli) {
                    $daftarMenuModel->update($produkId, [
                        'stok' => $produk->stok - $jumlahBeli
                    ]);
                    log_message('debug', "[Makanan] Stok berhasil dikurangi untuk ID=$produkId");
                }
            } elseif ($jenis === 'minuman') {
                $produk = $menuMinumanModel->find($produkId);
                log_message('debug', "[Minuman] ID=$produkId, Stok=" . ($produk->stok ?? 'null') . ", Jumlah Beli=$jumlahBeli");
                if ($produk && $produk->stok >= $jumlahBeli) {
                    $menuMinumanModel->update($produkId, [
                        'stok' => $produk->stok - $jumlahBeli
                    ]);
                    log_message('debug', "[Minuman] Stok berhasil dikurangi untuk ID=$produkId");
                }
            } elseif ($jenis === 'aqiqah') {
                $produk = $aqiqahModel->find($produkId);
                log_message('debug', "[Aqiqah] ID=$produkId, Stok=" . ($produk->stok ?? 'null') . ", Jumlah Beli=$jumlahBeli");
                if ($produk && $produk->stok >= $jumlahBeli) {
                    $aqiqahModel->update($produkId, [
                        'stok' => $produk->stok - $jumlahBeli
                    ]);
                    log_message('debug', "[Aqiqah] Stok berhasil dikurangi untuk ID=$produkId");
                }
            } else {
                log_message('debug', "[Transaksi] Jenis tidak dikenali: $jenis");
            }
        }

        // Kosongkan keranjang
        $keranjangModel->where('user_id', $userId)->delete();
        log_message('debug', "[Keranjang] Keranjang dikosongkan untuk user ID $userId");

        if ($metode == 'cod') {
            log_message('debug', "[Transaksi] Metode COD - redirect ke riwayat");
            return redirect()->to('/homeUser/riwayat')->with('sukses', 'Pesanan COD berhasil dibuat.');
        } else {
            session()->set('last_transaksi_id', $transaksiId);
            log_message('debug', "[Transaksi] Metode pembayaran bukan COD - redirect ke konfirmasi");
            return redirect()->to('/homeUser/konfirmasi')->with('sukses', 'Silakan konfirmasi pembayaran Anda.');
        }
    }

}

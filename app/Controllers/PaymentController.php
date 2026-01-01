<?php

namespace App\Controllers;
use App\Models\TransaksiModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserLoginModel;
use App\Models\KeranjangModel;
use App\Models\KonfirmasiModel;
use App\Models\KecamatanModel;
use App\Models\DesaModel;
use App\Models\RiwayatPesananModel;
class PaymentController extends BaseController
{

    public function index()
    {
        $session = session();

        if (!$session->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $userId = $session->get('id_user');
        $userModel = new UserLoginModel();
        $user = $userModel->find($userId);

        // Ambil data pengiriman dari session
        $pengiriman = $session->get('pengiriman');

        $ongkir = isset($pengiriman['ongkir']) ? (int) $pengiriman['ongkir'] : 0;

        $keranjangModel = new KeranjangModel();
        $beliSekarang = $session->get('beli_sekarang');

        if ($beliSekarang) {
            $keranjang = [$beliSekarang];
            $totalProduk = $beliSekarang['harga'] * $beliSekarang['jumlah'];
        } else {
            $keranjang = $keranjangModel->where('user_id', $userId)->findAll();

            if (empty($keranjang)) {
                return redirect()->to('/checkout')->with('swal_error', 'Silakan tambahkan produk terlebih dahulu.');
            }

            $totalProduk = 0;
            foreach ($keranjang as $item) {
                $totalProduk += $item['harga'] * $item['jumlah'];
            }
        }

        $totalHarga = $totalProduk + $ongkir;

        // Ambil nama kecamatan dan desa
        $kecamatanNama = '';
        $desaNama = '';

        if (isset($pengiriman['kecamatan_id'])) {
            $kecModel = new KecamatanModel();
            $kecamatan = $kecModel->find($pengiriman['kecamatan_id']);
            $kecamatanNama = $kecamatan['nama_kecamatan'] ?? '';
        }

        if (isset($pengiriman['desa_id'])) {
            $desaModel = new DesaModel();
            $desa = $desaModel->find($pengiriman['desa_id']);
            $desaNama = $desa['nama_desa'] ?? '';
        }

        return view('homeUser/payment', [
            'user' => $user,
            'keranjang' => $keranjang,
            'totalProduk' => $totalProduk,
            'ongkir' => $ongkir,
            'totalHarga' => $totalHarga,
            'pengiriman' => $pengiriman,
            'kecamatanNama' => $kecamatanNama,
            'desaNama' => $desaNama
        ]);
    }


    public function proses()
    {
        $session = session();

        // Validasi login
        if (!$session->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $userId = $session->get('id_user');

        // Ambil data dari form
        $alamat = $this->request->getPost('alamat');
        $no_hp = $this->request->getPost('no_hp');
        $metode = $this->request->getPost('metode_pembayaran');

        // Ambil data keranjang
        $keranjangModel = new KeranjangModel();
        $keranjang = $keranjangModel->where('user_id', $userId)->findAll();

        $totalProduk = 0;
        foreach ($keranjang as $item) {
            $totalProduk += $item['harga'] * $item['jumlah'];
        }
        $pengiriman = $session->get('pengiriman');
        $ongkir = isset($pengiriman['ongkir']) ? (int) $pengiriman['ongkir'] : 0;
        // Hitung total harga
        $totalHarga = $totalProduk + $ongkir;

        // Simpan ke tabel transaksi
        $transaksiModel = new TransaksiModel();
        $dataTransaksi = [
            'user_id' => $userId,
            'metode_pembayaran' => $metode,
            'total_harga' => $totalHarga,
            'tgl_pembayaran' => date('Y-m-d H:i:s'),
            'status' => 'pending',
            'alamat' => $alamat,
            'no_hp' => $no_hp
        ];
        $transaksiModel->insert($dataTransaksi);

        // Ambil ID transaksi yang baru saja disimpan
        $transaksiId = $transaksiModel->insertID();

        // Simpan ke riwayat pesanan
        $riwayatModel = new RiwayatPesananModel();
        foreach ($keranjang as $item) {
            $riwayatModel->insert([
                'transaksi_id' => $transaksiId,
                'produk_id' => $item['produk_id'], // ✅ TAMBAHKAN INI
                'nama_produk' => $item['nama_produk'],
                'foto' => $item['foto'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['harga'] * $item['jumlah'],
                'kategori' => $item['jenis'],
            ]);
        }

        // Kosongkan keranjang
        $keranjangModel->where('user_id', $userId)->delete();

        // Simpan ID transaksi ke session untuk konfirmasi
        $session->set('last_transaksi_id', $transaksiId);
        //simpan total ke session
        $session->set('last_total_harga', $totalHarga);

        // Redirect sesuai metode
        if ($metode == 'cod') {
            return redirect()->to('/riwayat')->with('success', 'Pesanan COD berhasil dilakukan.');
        } else {
            return redirect()->to('/konfirmasi')->with('success', 'Silakan lakukan konfirmasi pembayaran.');
        }
    }
    public function simpanTransaksi()
    {
        $session = session();
        $userId = $session->get('id_user');

        $transaksiModel = new TransaksiModel();
        $keranjangModel = new KeranjangModel();

        // Ambil dari POST
        $totalHarga = $this->request->getPost('total_harga');
        $metodePembayaran = $this->request->getPost('metode_pembayaran');
        $alamat = $this->request->getPost('alamat');
        $no_hp = $this->request->getPost('no_hp');

        // Simpan ke transaksi
        $transaksiData = [
            'user_id' => $userId,
            'metode_pembayaran' => $metodePembayaran,
            'total_harga' => $totalHarga,
            'tgl_pembayaran' => date('Y-m-d H:i:s'),
            'status' => 'pending',
            'alamat' => $alamat,
            'no_hp' => $no_hp,
        ];

        $transaksiModel->insert($transaksiData);

        // Clear keranjang
        $keranjangModel->where('user_id', $userId)->delete();

        return redirect()->to('/homeUser/konfirmasi');
    }
    // potongan di app/Controllers/PaymentController.php
    public function konfirmasi()
    {
        $transaksiId = session()->get('last_transaksi_id');
        if (!$transaksiId) {
            return redirect()->to('/riwayat');
        }

        return view('homeUser/konfirmasi', ['id' => $transaksiId]);
    }
    public function simpanKonfirmasi()
    {
        $konfirmasiModel = new KonfirmasiModel();

        $transaksiId = $this->request->getPost('transaksi_id'); // ✅ ambil dari form

        $nama = $this->request->getPost('pemilik-rekening');
        $transfer = $this->request->getPost('transfer_ke');
        $tanggal = $this->request->getPost('tanggal');
        $jumlah = $this->request->getPost('jumlah');
        $bukti = $this->request->getFile('bukti');

        if (!$transaksiId) {
            return redirect()->to('/riwayat')->with('error', 'Transaksi tidak ditemukan.');
        }

        if ($bukti && $bukti->isValid() && !$bukti->hasMoved()) {
            $buktiName = $bukti->getRandomName();
            $bukti->move('uploads/bukti_transfer', $buktiName);
        } else {
            return redirect()->back()->with('error', 'Gagal upload bukti transfer.');
        }

        $data = [
            'transaksi_id' => $transaksiId,
            'nama_rekening' => $nama,
            'transfer_ke' => $transfer,
            'tanggal_transfer' => $tanggal,
            'jumlah' => $jumlah,
            'bukti' => $buktiName,
        ];

        $konfirmasiModel->insert($data);

        return redirect()->to('/riwayat')->with('success', 'Konfirmasi berhasil dikirim.');
    }

    public function formUlang($id)
    {
        $transaksiModel = new TransaksiModel();
        $transaksi = $transaksiModel->find($id);

        if (!$transaksi || $transaksi->user_id != session('id_user')) {
            return redirect()->to('/riwayat')->with('error', 'Transaksi tidak ditemukan.');
        }

        return view('homeUser/formKonfirmasiUlang', ['transaksi' => $transaksi]);
    }

    public function uploadUlang($id)
    {
        $bukti = $this->request->getFile('bukti');

        if ($bukti && $bukti->isValid() && !$bukti->hasMoved()) {
            $namaBukti = $bukti->getRandomName();
            $bukti->move('uploads/bukti_transfer', $namaBukti);

            $model = new KonfirmasiModel();

            // Simpan bukti baru, tidak update yg lama
            $model->insert([
                'transaksi_id' => $id,
                'nama_rekening' => '-',
                'transfer_ke' => '-',
                'tanggal_transfer' => date('Y-m-d'),
                'jumlah' => 0,
                'bukti' => $namaBukti
            ]);

            return redirect()->to('/riwayat')->with('swal_success', 'Bukti tambahan berhasil dikirim.');
        }

        return redirect()->back()->with('swal_error', 'Upload bukti gagal.');
    }

}

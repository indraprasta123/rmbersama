<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DaftarMenuModel;
use App\Models\MenuMinumanModel;
use App\Models\PaketAqiqahModel;

class HomeUser extends BaseController
{
    public function home(): string
    {
        return view('homeUser/home');
    }

    public function about(): string
    {
        return view('homeUser/about');
    }

    public function contact(): string
    {
        return view('homeUser/contact');
    }

    public function checkout()
    {
        if (!session()->get('loginUser')) {
            return redirect()->to('/loginUser');
        }
        return view('homeUser/checkout');
    }


    public function produk(): string
    {
        $modelMakanan = new DaftarMenuModel();
        $modelMinuman = new MenuMinumanModel();
        $modelAqiqah = new PaketAqiqahModel();

        $data = [
            'daftarMenu' => $modelMakanan->asArray()->findAll(),
            'menuMinuman' => $modelMinuman->asArray()->findAll(),
            'paketAqiqah' => $modelAqiqah->asArray()->findAll(),
        ];

        return view('homeUser/produk', $data);
    }
    public function addToCart()
    {
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $harga = $this->request->getPost('harga');
        $kategori = $this->request->getPost('kategori');

        $cart = session()->get('cart') ?? [];

        // Cek jika item sudah ada
        $itemKey = $kategori . '_' . $id;
        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['jumlah'] += 1;
        } else {
            $cart[$itemKey] = [
                'id' => $id,
                'nama' => $nama,
                'harga' => $harga,
                'jumlah' => 1,
                'kategori' => $kategori
            ];
        }

        session()->set('cart', $cart);
        session()->setFlashdata('success', 'Item berhasil ditambahkan ke keranjang');
        return redirect()->to(base_url('homeUser/checkout'));
    }
    public function updatePassword()
    {
        $userModel = new \App\Models\UserLoginModel();
        $id_user = session()->get('id_user');

        // ⬅️ Tambahkan asArray() agar bisa akses dengan $user['password']
        $user = $userModel->asArray()->find($id_user);

        $old_password = $this->request->getPost('old_password');
        $new_password = $this->request->getPost('new_password');
        $confirm_password = $this->request->getPost('confirm_password');

        if (!password_verify($old_password, $user['password'])) {
            session()->setFlashdata('password_error', 'Password lama salah.');
            return redirect()->to('/homeUser/profile');
        }

        if ($new_password !== $confirm_password) {
            session()->setFlashdata('password_error', 'Konfirmasi password tidak cocok.');
            return redirect()->to('/homeUser/profile');
        }

        $userModel->update($id_user, [
            'password' => password_hash($new_password, PASSWORD_DEFAULT)
        ]);

        session()->setFlashdata('password_success', 'Password berhasil diubah.');
        return redirect()->to('/homeUser/profile');
    }



}

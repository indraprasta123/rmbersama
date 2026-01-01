<?php

namespace App\Controllers;
use App\Models\UserLoginModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileController extends BaseController
{
    public function index()
    {
        // Pastikan user sudah login
        if (!session()->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $userModel = new UserLoginModel();
        $userId = session()->get('id_user');
        $user = $userModel->find($userId);

        return view('homeUser/profile', ['user' => $user]);
    }
    public function update()
    {
        if (!session()->get('loginUser')) {
            return redirect()->to('/loginUser');
        }

        $userModel = new \App\Models\UserLoginModel();
        $userId = session()->get('id_user');
        $user = $userModel->find($userId);

        $data = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ];

        // Cek apakah ada upload foto baru
        $file = $this->request->getFile('profil');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFileBaru = $file->getRandomName();
            $file->move('uploads', $namaFileBaru);
            $data['profil'] = $namaFileBaru;

            // update juga di session agar navbar ikut berubah
            session()->set('profil', $namaFileBaru);
        }

        $userModel->update($userId, $data);

        return redirect()->to('/homeUser/profile')->with('sukses', 'Profil berhasil diperbarui.');
    }
}

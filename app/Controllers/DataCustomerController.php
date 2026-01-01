<?php

namespace App\Controllers;

use App\Models\UserLoginModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class DataCustomerController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserLoginModel(); // Inisialisasi UserModel sekali di sini
    }

    public function index()
    {
        $data['customers'] = $this->userModel->findAll();
        return view('admin/dataCustomer/index', $data);
    }

    public function create()
    {
        return view('admin/dataCustomer/create');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $data = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        // Cek apakah username atau email sudah ada
        $existing = $this->userModel->where('username', $data['username'])
            ->orWhere('email', $data['email'])
            ->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Username atau Email sudah digunakan')->withInput();
        }

        // Upload foto
        $foto = $this->request->getFile('profil');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads', $namaFoto);
            $data['profil'] = $namaFoto;
        }

        $this->userModel->insert($data);
        return redirect()->to('/admin/dataCustomer')->with('success', 'Data customer berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/dataCustomer')->with('error', 'Data customer tidak ditemukan');
        }
        return view('admin/dataCustomer/edit', ['user' => $user]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/admin/dataCustomer')->with('error', 'Data customer tidak ditemukan');
        }

        $data = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        // Jika password baru diisi, update
        $passwordBaru = $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            $data['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        // Upload foto baru jika ada
        $foto = $this->request->getFile('profil');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $namaFoto = $foto->getRandomName();
            $foto->move('uploads', $namaFoto);

            // Hapus foto lama
            if ($user->profil && file_exists('uploads/' . $user->profil)) {
                unlink('uploads/' . $user->profil);
            }

            $data['profil'] = $namaFoto;
        }

        $this->userModel->update($id, $data);
        return redirect()->to('/admin/dataCustomer')->with('success', 'Data customer berhasil diperbarui');
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        if ($user) {
            // Hapus foto jika ada
            if ($user->profil && file_exists('uploads/' . $user->profil)) {
                unlink('uploads/' . $user->profil);
            }

            $this->userModel->delete($id);
            return redirect()->to('/admin/dataCustomer')->with('success', 'Data customer berhasil dihapus');
        }

        return redirect()->to('/admin/dataCustomer')->with('error', 'Data customer tidak ditemukan');
    }
}

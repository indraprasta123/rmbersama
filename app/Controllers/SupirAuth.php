<?php

namespace App\Controllers;

use App\Models\SupirModel;

class SupirAuth extends BaseController
{
    public function login()
    {
        return view('supir/login');
    }

    public function attemptLogin()
    {
        $supirModel = new SupirModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $supir = $supirModel->where('username', $username)->first();

        if ($supir && password_verify($password, $supir->password)) {
            session()->set([
                'supir_id' => $supir->id,
                'supir_nama' => $supir->nama,
                'supir_login' => true
            ]);
            return redirect()->to('/supir/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau password salah');
    }

    public function register()
    {
        return view('supir/register');
    }

    public function attemptRegister()
    {
        $supirModel = new SupirModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama' => $this->request->getPost('nama'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
        ];

        $supirModel->insert($data);

        return redirect()->to('/supir/login')->with('success', 'Registrasi berhasil, silakan login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/supir/login');
    }
}

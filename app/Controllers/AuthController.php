<?php

namespace App\Controllers;
use Google\Client;
use Google\Service\Oauth2;

use App\Controllers\BaseController;
use App\Models\LoginAdminModel;
use App\Models\UserLoginModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    // Login Admin
    public function redirectToGoogle()
    {
        $client = new Client();
        $client->setClientId('413689072025-2sm7bqvdbcappp0tlomd1rbpoh3699pg.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('http://localhost:8080/google-callback');
        $client->addScope('email');
        $client->addScope('profile');

        return redirect()->to($client->createAuthUrl());
    }

    public function handleGoogleCallback()
    {
        $client = new Client();
        $client->setClientId('413689072025-2sm7bqvdbcappp0tlomd1rbpoh3699pg.apps.googleusercontent.com');
        $client->setClientSecret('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');
        $client->setRedirectUri('http://localhost:8080/google-callback');

        if ($this->request->getVar('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($this->request->getVar('code'));
            if (!isset($token['error'])) {
                $client->setAccessToken($token['access_token']);
                $google_service = new Oauth2($client);
                $google_user = $google_service->userinfo->get();

                // Cek apakah user sudah ada di database
                $userModel = new \App\Models\UserLoginModel();
                $user = $userModel->where('email', $google_user->email)->first();

                if (!$user) {
                    // Jika belum ada, simpan user baru
                    $userModel->save([
                        'username' => explode('@', $google_user->email)[0],
                        'nama' => $google_user->name,
                        'email' => $google_user->email,
                        'no_hp' => '',
                        'alamat' => '',
                        'password' => password_hash('default123', PASSWORD_DEFAULT),
                        'profil' => ''
                    ]);
                    $user = $userModel->where('email', $google_user->email)->first();
                }

                // Simpan ke session
                session()->set([
                    'loginUser' => true,
                    'id_user' => $user->id,
                    'username' => $user->username,
                    'nama' => $user->nama,
                    'no_hp' => $user->no_hp,
                    'email' => $user->email,
                    'role' => 'user',
                    'profil' => $user->profil,
                ]);

                return redirect()->to('/homeUser/home');
            }
        }

        return redirect()->to('/loginUser')->with('error', 'Login dengan Google gagal.');
    }

    public function login()
    {
        if ($this->request->getMethod() == 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('user_password');

            $model = new LoginAdminModel();
            $admin = $model->where('username', $username)->first();

            if ($admin && password_verify($password, $admin->user_password)) {
                session()->set([
                    'login' => true,
                    'username' => $admin->username,
                    'user_nama' => $admin->user_nama,
                    'user_email' => $admin->user_email,
                ]);
                return redirect()->to('/admin/dashboard');
            }

            session()->setFlashdata('eror', 'Username dan password salah');
            return redirect()->back();
        }

        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Login User
    public function loginUser()
    {
        if (session()->get('loginUser')) {
            return redirect()->to('/homeUser/checkout');
        }

        if ($this->request->getMethod() === 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $userModel = new UserLoginModel();
            $user = $userModel->where('username', $username)->first();

            if ($user && password_verify($password, $user->password)) {
                session()->set([
                    'loginUser' => true,
                    'id_user' => $user->id,
                    'username' => $user->username,
                    'nama' => $user->nama,
                    'no_hp' => $user->no_hp,
                    'email' => $user->email,
                    'role' => 'user',
                    'profil' => $user->profil,
                ]);
                return redirect()->to('/homeUser/home');
            }

            session()->setFlashdata('error', 'Username atau password salah.');
            return redirect()->back();
        }

        return view('auth/loginUser');
    }

    public function logoutUser()
    {
        session()->destroy();
        return redirect()->to('/loginUser');
    }

    // Tampilkan halaman register
    public function registerUser()
    {
        return view('auth/registerUser');
    }

    // Proses simpan register
    public function saveRegisterUser()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|min_length[4]|is_unique[userLogin.username]',
            'email' => 'required|valid_email|is_unique[userLogin.email]',
            'nama' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'password' => 'required|min_length[5]',
            'profil' => 'uploaded[profil]|is_image[profil]|mime_in[profil,image/jpg,image/jpeg,image/png]'
        ];

        $customErrors = [
            'username' => [
                'is_unique' => 'Username sudah digunakan, silakan coba yang lain.'
            ],
            'email' => [
                'is_unique' => 'Email sudah terdaftar, silakan coba yang lain.'
            ],
            'profil' => [
                'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.'
            ]
        ];

        if (!$this->validate($rules, $customErrors)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(', ', $validation->getErrors()));
        }

        $file = $this->request->getFile('profil');
        $namaFile = $file->getRandomName();
        $file->move('uploads', $namaFile);

        $model = new UserLoginModel();
        $model->save([
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'profil' => $namaFile
        ]);

        session()->setFlashdata('sukses', 'Registrasi berhasil, silakan login.');
        return redirect()->to('/loginUser');
    }

}

<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DaftarMenuModel;
use App\Models\PesananModel;
use CodeIgniter\HTTP\ResponseInterface;

class DaftarMenuController extends BaseController
{
    protected $modelDaftarMenu;
    public function __construct()
    {
        if (!session()->get('login')) {
            redirect()->to('/login')->with('eror', 'harus login duluu')->send();
            exit;
        }
        $this->modelDaftarMenu = new DaftarMenuModel();
    }
    public function index()
    {
        
        $data['daftarMenu'] = $this->modelDaftarMenu->findAll();
        return view('daftarMenu/index', $data);
    }
    public function show($id)
    {
        $data['daftarMenu'] = $this->modelDaftarMenu->getdaftarMenuWhere($id);
        return view('daftarMenu/show', $data);
    }

    public function create()
    {
        return view('daftarMenu/create');
    }

    public function store()
    {
        $data = [
            'nama_menu' => $this->request->getPost('nama_menu'),
            'menu_desc' => $this->request->getPost('menu_desc'),
            'harga' => $this->request->getPost('harga', FILTER_SANITIZE_NUMBER_INT),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_menu'] = $namaFile;
        }

        $this->modelDaftarMenu->save($data);
        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Daftar Menu Berhasil Ditambahkan'
        ]);
        return redirect()->to('daftarMenu');
    }

    public function edit($id)
    {
        $data['daftarMenu'] = $this->modelDaftarMenu->find($id);
        return view('daftarMenu/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id' => $id,
            'nama_menu' => $this->request->getPost('nama_menu'),
            'menu_desc' => $this->request->getPost('menu_desc'),
            'harga' => $this->request->getPost('harga', FILTER_SANITIZE_NUMBER_INT),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_menu'] = $namaFile;

            //menghapus foto lama jika ada saat edi
            $fotoLama = $this->request->getPost('foto_lama');
            if (!empty($fotoLama)) {
                $filePath = 'uploads/' . $fotoLama;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->modelDaftarMenu->save($data);

        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Daftar Menu Berhasil Diupdate'
        ]);
        return redirect()->to('daftarMenu');
    }

    public function delete($id)
    {
        //menghapus apabila ada data foreginKey
        $modelPesanan = new PesananModel();
        $cekPesanan = $modelPesanan->where('menu_id', $id)->countAllResults();

        if ($cekPesanan > 0) {
            return redirect()->to('daftarMenu')->with('gagal', 'Data daftarMenu tidak dapat dihapus karena digunakan di data Pesanan');
        }
        //untuk menghapus gambar di folder uploads secara otomatis ketika hapus data
        $daftarMenu = $this->modelDaftarMenu->find($id);
        if ($daftarMenu) {
            if (!empty($daftarMenu->foto_menu)) {
                $filePath = 'uploads/' . $daftarMenu->foto_menu;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }
        //proses menghapus data
        $this->modelDaftarMenu->delete($id);
        // buat flash data
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Daftar Menu Berhasil Dihapus'
        ]);
        //return halaman 
        return redirect()->to('daftarMenu');
    }
}
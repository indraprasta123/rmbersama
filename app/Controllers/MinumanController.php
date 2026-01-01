<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\MenuMinumanModel;

class MinumanController extends BaseController
{
    protected $modelMenuMinuman;
    public function __construct()
    {
        if (!session()->get('login')) {
            redirect()->to('/login')->with('eror', 'harus login duluu')->send();
            exit;
        }
        $this->modelMenuMinuman= new MenuMinumanModel();
    }
    public function index()
    {
        
        $data['menuMinuman'] = $this->modelMenuMinuman->findAll();
        return view('menuMinuman/index', $data);
    }
    public function show($id)
    {
        $data['menuMinuman'] = $this->modelMenuMinuman->getMenuMinumanWhere($id);
        return view('menuMinuman/show', $data);
    }

    public function create()
    {
        return view('menuMinuman/create');
    }

    public function store()
    {
        $data = [
            'nama_menuMinuman' => $this->request->getPost('nama_menuMinuman'),
            'menu_descMinuman' => $this->request->getPost('menu_descMinuman'),
            'harga_minuman' => $this->request->getPost('harga_minuman'),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_minuman'] = $namaFile;
        }

        $this->modelMenuMinuman->save($data);
        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Menu Minuman Berhasil Ditambahkan'
        ]);
        return redirect()->to('menuMinuman');
    }

    public function edit($id)
    {
        $data['menuMinuman'] = $this->modelMenuMinuman->find($id);
        return view('menuMinuman/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id' => $id,
            'nama_menuMinuman' => $this->request->getPost('nama_menuMinuman'),
            'menu_descMinuman' => $this->request->getPost('menu_descMinuman'),
            'harga_minuman' => $this->request->getPost('harga_minuman'),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_minuman'] = $namaFile;

            //menghapus foto lama jika ada saat edi
            $fotoLama = $this->request->getPost('foto_lama');
            if (!empty($fotoLama)) {
                $filePath = 'uploads/' . $fotoLama;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->modelMenuMinuman->save($data);

        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Menu Minuman Berhasil Diupdate'
        ]);
        return redirect()->to('menuMinuman');
    }

    public function delete($id)
    {
        //menghapus apabila ada data foreginKey
        $modelPesanan = new PesananModel();
        $cekPesanan = $modelPesanan->where('menu_id', $id)->countAllResults();

        if ($cekPesanan > 0) {
            return redirect()->to('menuMinuman')->with('gagal', 'Data MenuMinumanmodelMenuMinumantidak dapat dihapus karena digunakan di data Pesanan');
        }
        //untuk menghapus gambar di folder uploads secara otomatis ketika hapus data
        $menuMinuman= $this->modelMenuMinuman->find($id);
        if ($menuMinuman) {
            if (!empty($menuMinuman->foto_minuman)) {
                $filePath = 'uploads/' . $menuMinuman->foto_minuman;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }
        //proses menghapus data
        $this->modelMenuMinuman->delete($id);
        // buat flash data
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Menu Minuman Berhasil Dihapus'
        ]);
        //return halaman 
        return redirect()->to('menuMinuman');
    }
    

}
<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PaketAqiqahModel;
class AqiqahController extends BaseController
{
    protected $modelAqiqah;
    public function __construct()
    {
        if (!session()->get('login')) {
            redirect()->to('/login')->with('eror', 'harus login duluu')->send();
            exit;
        }
        $this->modelAqiqah = new PaketAqiqahModel();
    }
    public function index()
    {

        $data['aqiqah'] = $this->modelAqiqah->findAll();
        return view('aqiqah/index', $data);
    }
    public function show($id)
    {
        $data['aqiqah'] = $this->modelAqiqah->find($id);
        return view('aqiqah/show', $data);
    }


    public function create()
    {
        return view('aqiqah/create');
    }

    public function store()
    {
        $data = [
            'nama_aqiqah' => $this->request->getPost('nama_aqiqah'),
            'desc_aqiqah' => $this->request->getPost('desc_aqiqah'),
            'harga_aqiqah' => $this->request->getPost('harga_aqiqah', FILTER_SANITIZE_NUMBER_INT),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_aqiqah'] = $namaFile;
        }

        $this->modelAqiqah->save($data);
        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Paket Aqiqah Berhasil Ditambahkan'
        ]);
        return redirect()->to('aqiqah');
    }

    public function edit($id)
    {
        $data['aqiqah'] = $this->modelAqiqah->find($id);
        return view('aqiqah/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'id' => $id,
            'nama_aqiqah' => $this->request->getPost('nama_aqiqah'),
            'desc_aqiqah' => $this->request->getPost('desc_aqiqah'),
            'harga_aqiqah' => $this->request->getPost('harga_aqiqah', FILTER_SANITIZE_NUMBER_INT),
        ];

        //menghandle membuat foto
        $fileFoto = $this->request->getFile('file_foto');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFile = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFile);
            $data['foto_aqiqah'] = $namaFile;

            //menghapus foto lama jika ada saat edi
            $fotoLama = $this->request->getPost('foto_lama');
            if (!empty($fotoLama)) {
                $filePath = 'uploads/' . $fotoLama;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->modelAqiqah->save($data);

        //membuat flass data dengan sweetAlert
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Paket Aqiqah Berhasil Diupdate'
        ]);
        return redirect()->to('aqiqah');
    }

    public function delete($id)
    {
        //menghapus apabila ada data foreginKey
        // $modelPesanan = new PesananModel();
        // $cekPesanan = $modelPesanan->where('aqiqah_id', $id)->countAllResults();

        // if ($cekPesanan > 0) {
        //     return redirect()->to('aqiqah')->with('gagal', 'Data aqiqah tidak dapat dihapus karena digunakan di data Pesanan');
        // }
        //untuk menghapus gambar di folder uploads secara otomatis ketika hapus data
        $aqiqah = $this->modelAqiqah->find($id);
        if ($aqiqah) {
            if (!empty($aqiqah->foto_aqiqah)) {
                $filePath = 'uploads/' . $aqiqah->foto_aqiqah;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }
        //proses menghapus data
        $this->modelAqiqah->delete($id);
        // buat flash data
        session()->setFlashdata([
            'swal_icon' => 'success',
            'swal_title' => 'Sukses',
            'swal_text' => 'Data Paket Aqiqah Berhasil Dihapus'
        ]);
        //return halaman 
        return redirect()->to('aqiqah');
    }
}
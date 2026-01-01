<?php

namespace App\Controllers\Admin;
use App\Models\KecamatanModel;
use App\Models\DesaModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class OngkirController extends BaseController
{
    public function index()
    {
        $kecamatanModel = new KecamatanModel();
        $data['kecamatans'] = $kecamatanModel->findAll();
        return view('admin/ongkir/index', $data);
    }

    public function tambahKecamatan()
    {
        $model = new KecamatanModel();
        $model->save([
            'nama_kecamatan' => $this->request->getPost('nama_kecamatan'),
            'ongkir' => $this->request->getPost('ongkir'),
        ]);
        return redirect()->to('/admin/ongkir');
    }

    public function detailDesa($kecamatan_id)
    {
        $desaModel = new DesaModel();
        $kecamatanModel = new KecamatanModel();

        $data['desa'] = $desaModel->where('kecamatan_id', $kecamatan_id)->findAll();
        $data['kecamatan_id'] = $kecamatan_id;
        $data['kecamatan'] = $kecamatanModel->find($kecamatan_id); // Tambahkan ini

        return view('admin/ongkir/desa', $data);
    }

    public function tambahDesa($kecamatan_id)
    {
        $model = new DesaModel();
        $model->save([
            'kecamatan_id' => $kecamatan_id,
            'nama_desa' => $this->request->getPost('nama_desa'),
        ]);
        return redirect()->to('/admin/ongkir/desa/' . $kecamatan_id)
            ->with('success', 'Desa berhasil ditambahkan.');
    }
    // ====================== KECAMATAN ======================

    public function editKecamatan($id)
    {
        $model = new KecamatanModel();
        $kecamatan = $model->find($id);
        return view('admin/ongkir/edit_kecamatan', ['kecamatan' => $kecamatan]);
    }

    public function updateKecamatan($id)
    {
        $model = new KecamatanModel();
        $model->update($id, [
            'nama_kecamatan' => $this->request->getPost('nama_kecamatan'),
            'ongkir' => $this->request->getPost('ongkir'),
        ]);
        return redirect()->to('/admin/ongkir')->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function deleteKecamatan($id)
    {
        $model = new KecamatanModel();
        $desaModel = new DesaModel();

        // Hapus desa-desa yang terkait terlebih dahulu
        $desaModel->where('kecamatan_id', $id)->delete();
        $model->delete($id);

        return redirect()->to('/admin/ongkir')->with('success', 'Kecamatan dan desa terkait dihapus.');
    }


    // ====================== DESA ======================

    public function editDesa($kecamatan_id, $desa_id)
    {
        $model = new DesaModel();
        $desa = $model->find($desa_id);

        return view('admin/ongkir/edit_desa', [
            'desa' => $desa,
            'kecamatan_id' => $kecamatan_id
        ]);
    }

    public function updateDesa($kecamatan_id, $desa_id)
    {
        $model = new DesaModel();
        $model->update($desa_id, [
            'nama_desa' => $this->request->getPost('nama_desa')
        ]);
        return redirect()->to('/admin/ongkir/desa/' . $kecamatan_id)->with('success', 'Desa berhasil diperbarui.');
    }

    public function deleteDesa($kecamatan_id, $desa_id)
    {
        $model = new DesaModel();
        $model->delete($desa_id);
        return redirect()->to('/admin/ongkir/desa/' . $kecamatan_id)->with('success', 'Desa berhasil dihapus.');
    }

}

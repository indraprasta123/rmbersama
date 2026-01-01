<?php

namespace App\Models;

use CodeIgniter\Model;

class DaftarMenuModel extends Model
{
    protected $table = 'daftarmenu';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nama_menu', 'harga', 'stok', 'menu_desc', 'foto_menu'];

    public function getdaftarMenuWhere($id)
    {
        return $this->where('id', $id)->first(); // Tidak perlu JOIN
    }


}

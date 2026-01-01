<?php

namespace App\Models;

use CodeIgniter\Model;

class SupirModel extends Model
{
    protected $table = 'supir';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $allowedFields = ['username', 'password', 'nama', 'no_hp', 'alamat', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}

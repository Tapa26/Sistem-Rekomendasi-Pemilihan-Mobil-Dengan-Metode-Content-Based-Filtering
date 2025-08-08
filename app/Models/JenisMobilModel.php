<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisMobilModel extends Model
{
    protected $table = 'jenis_mobil';
    protected $primaryKey = 'id_jenis_mobil';
    protected $allowedFields = ['jenis_mobil'];
}

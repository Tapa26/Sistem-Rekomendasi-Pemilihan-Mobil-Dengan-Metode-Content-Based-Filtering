<?php

namespace App\Models;

use CodeIgniter\Model;

class LogHasilModel extends Model
{
    protected $table = 'log_hasil';
    protected $primaryKey = 'id_log_hasil';
    protected $allowedFields = ['id_log_aktivitas', 'id_alternatif'];
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class LogRekomendasiModel extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log_aktivitas';
    protected $allowedFields = ['nama', 'alamat', 'notel', 'waktu', 'email', 'mesin', 'warna', 'brand', 'jenis_mobil', 'jumlah_seat', 'harga'];
}

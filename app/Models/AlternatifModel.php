<?php

namespace App\Models;

use CodeIgniter\Model;

class AlternatifModel extends Model
{
    protected $table = 'alternatif';
    protected $primaryKey = 'id_alternatif';
    protected $allowedFields = ['kode_alternatif', 'nama_alternatif', 'performa', 'aksel', 'handling', 'efisiensi', 'harga', 'pajak', 'gambar'];

    public function getAlternatif($id_alternatif = false)
    {
        if ($id_alternatif == false) {
            return $this->findAll();
        }

        return $this->where(['id_alternatif' => $id_alternatif])->first();
    }
}

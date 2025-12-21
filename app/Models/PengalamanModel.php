<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'tb_pengalaman';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nim', 'posisi', 'perusahaan', 'tahun_masuk', 'tahun_keluar', 'deskripsi'];
}

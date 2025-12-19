<?php

namespace App\Models;

use CodeIgniter\Model;

class CvModel extends Model
{
    protected $table            = 'tb_cv';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    // KOLOM YANG BOLEH DIISI:
    protected $allowedFields    = ['nim', 'nama', 'alamat', 'email', 'no_hp', 'deskripsi', 'foto'];

    // Dates
    protected $useTimestamps = true; // Biar created_at & updated_at otomatis
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

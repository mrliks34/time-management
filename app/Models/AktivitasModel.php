<?php

namespace App\Models;

use CodeIgniter\Model;

class AktivitasModel extends Model
{
    protected $table            = 'tb_aktivitas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // --- INI YANG BIKIN ERROR (KEMARIN KITA LUPA ISI) ---
    // Kita harus daftar-in semua kolom yang mau diinput
    protected $allowedFields    = [
        'nim',
        'tanggal',
        'jam',
        'nama_aktivitas',
        'keterangan',
        'file_bukti',
        'is_done'
    ];

    // Aktifin Tanggal Otomatis (Optional tapi bagus)
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}

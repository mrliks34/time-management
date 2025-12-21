<?php

namespace App\Models;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $table = 'tb_skill';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nim', 'nama_skill'];
}

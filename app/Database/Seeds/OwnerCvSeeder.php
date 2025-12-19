<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OwnerCvSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nim'       => '23050904', // NIM LU (Pastikan sama biar nanti bisa diedit pas lu login)
            'nama'      => 'Abdul Malik Hidayatullah',
            'alamat'    => 'Jakarta, Indonesia',
            'email'     => 'malik@student.uym.ac.id',
            'no_hp'     => '081234567890',
            'deskripsi' => 'Fullstack Developer & Mahasiswa UYM. Mengembangkan aplikasi manajemen waktu berbasis CodeIgniter 4.',
            'foto'      => 'https://ui-avatars.com/api/?name=Abdul+Malik&background=0D8ABC&color=fff',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // Cek dulu biar gak duplikat
        if ($this->db->table('tb_cv')->where('nim', '23050904')->countAllResults() == 0) {
            $this->db->table('tb_cv')->insert($data);
        }
    }
}

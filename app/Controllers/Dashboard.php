<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\CvModel; // Load model database

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. Siapkan Model
        $apiModel = new ApiModel();
        $cvModel  = new CvModel();

        // 2. Tentukan NIM siapa yang mau ditampilkan?
        if (session()->get('is_logged_in')) {
            // Kalo Login: Pake NIM User
            $nimTarget = session()->get('nim');
            $token = session()->get('token_kampus');

            // Tarik Tugas (Hanya kalau login)
            $raw_tugas = $apiModel->getTugas($token);
            $tugas = $this->filterTugas($raw_tugas); // (Fungsi filter dipisah biar rapi)

        } else {
            // Kalo Belum Login (Public View): Pake NIM OWNER (Lu)
            $nimTarget = '23050904'; // Hardcode NIM lu cuma disini sebagai default
            $tugas = []; // Gak nampilin tugas kalo gak login
        }

        // 3. AMBIL CV DARI DATABASE (Aman & Bisa Diedit!)
        $data_cv = $cvModel->where('nim', $nimTarget)->first();

        // Jaga-jaga kalo database kosong banget (belum di-seed)
        if (!$data_cv) {
            $data_cv = [
                'nama' => 'User Belum Terdaftar',
                'nim' => $nimTarget,
                'foto' => 'https://via.placeholder.com/150',
                'deskripsi' => 'Data belum tersedia di database.'
            ];
        }

        // 4. Hitung Statistik Sederhana
        $stats = [
            'total'  => count($tugas),
            'persen' => 60 // Nanti kita bikin dinamis
        ];

        $data = [
            'tugas' => $tugas,
            'cv'    => $data_cv,
            'stats' => $stats,
            'notif_count' => 0 // Nanti diisi logika deadline
        ];

        return view('dashboard_view', $data);
    }

    // Fungsi Helper buat Filter Tugas
    private function filterTugas($raw_tugas)
    {
        $aktif = [];
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai'])) {
                    if (strtotime($t['waktu_selesai']) > time()) {
                        $aktif[] = $t;
                    }
                }
            }
        }
        return $aktif;
    }
}

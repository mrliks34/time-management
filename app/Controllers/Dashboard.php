<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\CvModel;
use App\Models\AktivitasModel; // Panggil model aktivitas

class Dashboard extends BaseController
{
    public function index()
    {
        $apiModel = new ApiModel();
        $cvModel  = new CvModel();
        $aktivitasModel = new AktivitasModel();

        // 1. Cek Login & Ambil CV
        if (session()->get('is_logged_in')) {
            $nimTarget = session()->get('nim');
            $token = session()->get('token_kampus');
            $raw_tugas = $apiModel->getTugas($token);

            // Ambil Aktivitas Manual dari Database
            $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        } else {
            $nimTarget = '23050904'; // Default Owner
            $raw_tugas = [];
            $manual_tugas = [];
        }

        // 2. GABUNGKAN DATA API + MANUAL
        // Kita ubah format data manual biar mirip data API supaya bisa diloop bareng
        $final_tugas = [];

        // A. Masukkan Tugas API (Difilter yg aktif aja)
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) > time()) {
                    $final_tugas[] = [
                        'jenis'  => 'API', // Penanda ini dari Kampus
                        'judul'  => $t['judul'],
                        // COBA CARI NAMA MATKUL: Cek berbagai kemungkinan key array
                        'matkul' => $t['pertemuan']['nama_mata_kuliah'] ?? $t['pertemuan']['nama_resmi'] ?? $t['pertemuan']['id_mata_kuliah'] ?? 'Umum',
                        'waktu'  => $t['waktu_selesai'],
                        'id'     => $t['id']
                    ];
                }
            }
        }

        // B. Masukkan Tugas Manual
        foreach ($manual_tugas as $m) {
            $final_tugas[] = [
                'jenis'  => 'MANUAL', // Penanda ini Manual
                'judul'  => $m['nama_aktivitas'],
                'matkul' => 'Aktivitas Pribadi',
                'waktu'  => $m['tanggal'] . ' ' . $m['jam'], // Gabung tgl & jam
                'id'     => $m['id']
            ];
        }

        // C. Sorting berdasarkan Deadline Terdekat
        usort($final_tugas, function ($a, $b) {
            return strtotime($a['waktu']) - strtotime($b['waktu']);
        });

        // 3. Ambil CV
        $data_cv = $cvModel->where('nim', $nimTarget)->first();
        if (!$data_cv) {
            $data_cv = ['nama' => 'User', 'nim' => $nimTarget, 'foto' => null];
        }

        // 4. Hitung Statistik
        $stats = ['persen' => 60]; // Dummy dulu

        $data = [
            'tugas' => $final_tugas,
            'cv'    => $data_cv,
            'stats' => $stats
        ];

        return view('dashboard_view', $data);
    }
}

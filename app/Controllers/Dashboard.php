<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\CvModel;
use App\Models\AktivitasModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $apiModel = new ApiModel();
        $cvModel  = new CvModel();
        $aktivitasModel = new AktivitasModel();

        // 1. KAMUS MATKUL
        $kamus_matkul = [
            'IKM501' => 'Pemrograman SQL',
            'IKM502' => 'Inovasi Produk Perangkat Lunak',
            'IKM503' => 'Desain UI/UX',
            'IKM504' => 'Pemrograman Web',
            'IKM506' => 'Internet of Things',
        ];

        // 2. AMBIL DATA
        if (session()->get('is_logged_in')) {
            $nimTarget = session()->get('nim');
            $token = session()->get('token_kampus');
            $raw_tugas = $apiModel->getTugas($token);
            $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        } else {
            $nimTarget = '23050904';
            $raw_tugas = [];
            $manual_tugas = [];
        }

        // 3. GABUNG DATA
        $final_tugas = [];
        $sekarang = time();

        // A. API
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;

                $nama_api = $t['kelas_kuliah']['mata_kuliah']['nama'] ?? $t['mata_kuliah']['nama'] ?? null;
                $kode = $t['kelas_kuliah']['mata_kuliah']['kode'] ?? $t['id_mata_kuliah'] ?? 'UMUM';

                $final_tugas[] = [
                    'jenis'   => 'API',
                    'judul'   => $t['judul'],
                    'matkul'  => $nama_api ?? $kamus_matkul[$kode] ?? $kode,
                    'waktu'   => $t['waktu_selesai'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                    'id'      => $t['id'],
                    'is_done' => (isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0),
                    'file_bukti' => null,
                    'timestamp' => strtotime($t['waktu_selesai'] ?? 'now') // Buat sorting JS
                ];
            }
        }

        // B. MANUAL
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            if (strtotime($waktu_manual) < $sekarang) continue;

            $final_tugas[] = [
                'jenis'   => 'MANUAL',
                'judul'   => $m['nama_aktivitas'],
                'matkul'  => 'Kegiatan Pribadi',
                'waktu'   => $waktu_manual,
                'id'      => $m['id'],
                'is_done' => false,
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // Sorting Default (PHP)
        usort($final_tugas, function ($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        // Hitung Stats
        $total_mingguan = 0;
        $selesai_mingguan = 0;
        foreach ($final_tugas as $ft) {
            if (($ft['timestamp'] - $sekarang) < 604800) {
                $total_mingguan++;
                if ($ft['is_done']) $selesai_mingguan++;
            }
        }
        $persen = ($total_mingguan > 0) ? round(($selesai_mingguan / $total_mingguan) * 100) : 0;

        $data = [
            'tugas' => $final_tugas, // Kirim SEMUA data (Pagination kita handle di JS atau biarin scroll)
            'cv'    => $cvModel->where('nim', $nimTarget)->first() ?? ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null],
            'stats' => ['persen' => $persen]
        ];

        return view('dashboard_view', $data);
    }
}

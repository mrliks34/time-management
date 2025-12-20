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
        $request = \Config\Services::request();

        // 1. AMBIL PARAMETER URL (Page, Search, Filter)
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10; // SESUAI SYARAT PDF POINT 4C

        // 2. LOAD DATA MENTAH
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

        // 3. GABUNG & OLAH DATA
        $all_tugas = [];
        $sekarang = time();

        // A. Proses API
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;

                $nama_matkul = $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum';

                $all_tugas[] = [
                    'jenis'   => 'API',
                    'judul'   => $t['judul'],
                    'matkul'  => $nama_matkul,
                    'waktu'   => $t['waktu_selesai'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                    'id'      => $t['id'],
                    'is_done' => (isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0),
                    'file_bukti' => null,
                    'timestamp' => strtotime($t['waktu_selesai'] ?? 'now')
                ];
            }
        }

        // B. Proses Manual
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];

            $all_tugas[] = [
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

        // 4. HITUNG STATISTIK CHART (SEBELUM DISARING)
        $total_minggu_ini = 0;
        $selesai_minggu_ini = 0;

        foreach ($all_tugas as $t) {
            if (($t['timestamp'] - $sekarang) > 0 && ($t['timestamp'] - $sekarang) <= 604800) {
                $total_minggu_ini++;
                if ($t['is_done']) {
                    $selesai_minggu_ini++;
                }
            }
        }
        $persen = ($total_minggu_ini > 0) ? round(($selesai_minggu_ini / $total_minggu_ini) * 100) : 0;

        // 5. FILTERING SERVER-SIDE (Search & Kategori)
        if ($keyword) {
            $all_tugas = array_filter($all_tugas, function ($item) use ($keyword) {
                return stripos($item['judul'], $keyword) !== false || stripos($item['matkul'], $keyword) !== false;
            });
        }
        if ($filter && $filter != 'ALL') {
            $all_tugas = array_filter($all_tugas, function ($item) use ($filter) {
                return $item['jenis'] == $filter;
            });
        }

        // 6. SORTING
        usort($all_tugas, function ($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        // 7. PAGINATION MANUAL
        $totalItems = count($all_tugas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        // 8. KIRIM DATA KE VIEW (Termasuk $filters yang tadi error)
        $data = [
            'tugas' => $tugas_tampil,
            'pager' => [
                'current' => $page,
                'total'   => $totalPages,
                'next'    => ($page < $totalPages) ? $page + 1 : null,
                'prev'    => ($page > 1) ? $page - 1 : null,
                'params'  => "&search=$keyword&filter=$filter"
            ],
            'cv'    => $cvModel->where('nim', $nimTarget)->first() ?? ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null],
            'stats' => [
                'persen' => $persen,
                'total_week' => $total_minggu_ini,
                'done_week'  => $selesai_minggu_ini
            ],
            // INI YANG DITUNGGU-TUNGGU SAMA VIEW BIAR GAK ERROR
            'filters' => [
                'search' => $keyword,
                'filter' => $filter ?? 'ALL'
            ]
        ];

        return view('dashboard_view', $data);
    }

    // --- FITUR AJAX: SEARCH & FILTER TANPA RELOAD ---
    public function load_data()
    {
        $request = \Config\Services::request();
        $apiModel = new ApiModel();
        $aktivitasModel = new AktivitasModel(); // Pastikan model ini di-load

        // 1. AMBIL PARAMETER
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // 2. LOAD DATA (SAMA SEPERTI INDEX)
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
        $all_tugas = [];
        $sekarang = time();

        // API
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;
                $nama_matkul = $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum';
                $all_tugas[] = [
                    'jenis' => 'API',
                    'judul' => $t['judul'],
                    'matkul' => $nama_matkul,
                    'waktu' => $t['waktu_selesai'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                    'id' => $t['id'],
                    'is_done' => (isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0),
                    'file_bukti' => null,
                    'timestamp' => strtotime($t['waktu_selesai'] ?? 'now')
                ];
            }
        }
        // MANUAL
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = [
                'jenis' => 'MANUAL',
                'judul' => $m['nama_aktivitas'],
                'matkul' => 'Kegiatan Pribadi',
                'waktu' => $waktu_manual,
                'id' => $m['id'],
                'is_done' => false,
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // 4. HITUNG STATS CHART
        $total_week = 0;
        $done_week = 0;
        foreach ($all_tugas as $t) {
            if (($t['timestamp'] - $sekarang) > 0 && ($t['timestamp'] - $sekarang) <= 604800) {
                $total_week++;
                if ($t['is_done']) $done_week++;
            }
        }
        $persen = ($total_week > 0) ? round(($done_week / $total_week) * 100) : 0;

        // 5. FILTERING
        if ($keyword) {
            $all_tugas = array_filter($all_tugas, function ($item) use ($keyword) {
                return stripos($item['judul'], $keyword) !== false || stripos($item['matkul'], $keyword) !== false;
            });
        }
        if ($filter && $filter != 'ALL') {
            $all_tugas = array_filter($all_tugas, function ($item) use ($filter) {
                return $item['jenis'] == $filter;
            });
        }

        // 6. SORTING & PAGINATION
        usort($all_tugas, function ($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        $totalItems = count($all_tugas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        // 7. RETURN JSON (Data Matang)
        return $this->response->setJSON([
            'tugas' => $tugas_tampil,
            'pager' => [
                'current' => $page,
                'total' => $totalPages,
                'prev' => ($page > 1) ? $page - 1 : null,
                'next' => ($page < $totalPages) ? $page + 1 : null
            ],
            'stats' => ['persen' => $persen, 'total_week' => $total_week, 'done_week' => $done_week]
        ]);
    }
}

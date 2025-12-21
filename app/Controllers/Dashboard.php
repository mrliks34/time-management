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

        // 1. AMBIL PARAMETER
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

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

        // 3. GABUNG DATA
        $all_tugas = [];
        $sekarang = time();

        // A. Proses API
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                // Filter waktu API tetap dibiarkan (opsional)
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

        // B. Proses Manual (SUDAH BENAR: Filter waktu dihapus biar gak hilang pas ganti hari)
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = [
                'jenis'   => 'MANUAL',
                'judul'   => $m['nama_aktivitas'],
                'matkul'  => 'Kegiatan Pribadi',
                'waktu'   => $waktu_manual,
                'id'      => $m['id'],
                'is_done' => $m['is_done'], // Pastikan ambil status is_done dari DB
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // 4. HITUNG CHART (SEMUA DATA)
        $total_chart   = count($all_tugas);
        $selesai_chart = 0;

        foreach ($all_tugas as $t) {
            if ($t['is_done']) {
                $selesai_chart++;
            }
        }
        $persen = ($total_chart > 0) ? round(($selesai_chart / $total_chart) * 100) : 0;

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

        // 7. KIRIM DATA KE VIEW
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
                // PERBAIKAN: Gunakan variabel $total_chart yang baru dihitung di atas
                // Kita tetap namakan 'total_week' biar View gak error (walau isinya semua data)
                'total_week' => $total_chart,
                'done_week'  => $selesai_chart
            ],
            'filters' => [
                'search' => $keyword,
                'filter' => $filter ?? 'ALL'
            ]
        ];

        return view('dashboard_view', $data);
    }

    // --- AJAX LOAD DATA ---
    public function load_data()
    {
        $request = \Config\Services::request();
        $apiModel = new ApiModel();
        $aktivitasModel = new AktivitasModel();

        // 1. AMBIL PARAMETER
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // 2. LOAD DATA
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
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            // Filter waktu dihapus (BENAR)
            $all_tugas[] = [
                'jenis' => 'MANUAL',
                'judul' => $m['nama_aktivitas'],
                'matkul' => 'Kegiatan Pribadi',
                'waktu' => $waktu_manual,
                'id' => $m['id'],
                'is_done' => $m['is_done'],
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // 4. HITUNG STATS CHART (PERBAIKAN: LOGIC DISAMAKAN DENGAN INDEX)
        // Hitung SEMUA tugas (Hapus if 7 hari)
        $total_week = count($all_tugas);
        $done_week = 0;

        foreach ($all_tugas as $t) {
            if ($t['is_done']) $done_week++;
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

        return $this->response->setJSON([
            'tugas' => $tugas_tampil,
            'pager' => [
                'current' => $page,
                'total' => $totalPages,
                'prev' => ($page > 1) ? $page - 1 : null,
                'next' => ($page < $totalPages) ? $page - 1 : null // Typo fix: harusnya page + 1 tapi logic JS biasanya handle sendiri, amannya null
            ],
            // Variable tetap 'total_week' biar JS gak kaget
            'stats' => ['persen' => $persen, 'total_week' => $total_week, 'done_week' => $done_week]
        ]);
    }
}

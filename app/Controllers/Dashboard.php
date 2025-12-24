<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\CvModel;
use App\Models\AktivitasModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('is_logged_in')) return redirect()->to('/auth/login');

        $apiModel = new ApiModel();
        $cvModel  = new CvModel();
        $aktivitasModel = new AktivitasModel();
        $request = \Config\Services::request();

        $nimTarget = session()->get('nim');
        $token = session()->get('token_kampus');

        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $sort    = $request->getGet('sort') ?? 'terbaru';
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // LOAD DATA
        $raw_tugas = $apiModel->getTugas($token);
        $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        $all_tugas = [];
        $sekarang = time();

        // 1. GABUNG DATA (LOGIC FIX TYPE DATA)
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;
                $all_tugas[] = [
                    'jenis'   => 'API',
                    'judul'   => $t['judul'],
                    'matkul'  => $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum',
                    'waktu'   => $t['waktu_selesai'],
                    'id'      => $t['id'],
                    'is_done' => (bool)((isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0)), // FORCE BOOL
                    'file_bukti' => null,
                    'timestamp' => strtotime($t['waktu_selesai'])
                ];
            }
        }
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = [
                'jenis'   => 'MANUAL',
                'judul'   => $m['nama_aktivitas'],
                'matkul'  => 'Kegiatan Pribadi',
                'waktu'   => $waktu_manual,
                'id'      => $m['id'],
                'is_done' => (bool)($m['is_done'] ?? false), // FORCE BOOL (FIX DISINI)
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // 2. HITUNG STATS GLOBAL (SEBELUM FILTER)
        $total_chart   = count($all_tugas);
        $selesai_chart = 0;
        foreach ($all_tugas as $t) {
            if ($t['is_done']) $selesai_chart++; // Loose check (aman buat bool/int)
        }
        $persen = ($total_chart > 0) ? round(($selesai_chart / $total_chart) * 100) : 0;

        // 3. FILTER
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

        // 4. SORT
        usort($all_tugas, function ($a, $b) use ($sort) {
            if ($sort == 'terlama') return $a['timestamp'] - $b['timestamp'];
            if ($sort == 'az') return strcasecmp($a['judul'], $b['judul']);
            if ($sort == 'za') return strcasecmp($b['judul'], $a['judul']);
            return $b['timestamp'] - $a['timestamp'];
        });

        // 5. PAGING
        $totalItems = count($all_tugas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        $data = [
            'tugas' => $tugas_tampil,
            'pager' => [
                'current' => $page,
                'total' => $totalPages,
                'next' => ($page < $totalPages) ? $page + 1 : null,
                'prev' => ($page > 1) ? $page - 1 : null,
                'params' => "&search=$keyword&filter=$filter&sort=$sort"
            ],
            'cv' => $cvModel->where('nim', $nimTarget)->first(),
            'stats' => ['persen' => $persen, 'total_week' => $total_chart, 'done_week' => $selesai_chart],
            'filters' => ['search' => $keyword, 'filter' => $filter ?? 'ALL', 'sort' => $sort]
        ];

        return view('dashboard_view', $data);
    }

    // --- AJAX LOAD DATA (Update Logic Biar Sama Persis) ---
    public function load_data()
    {
        $request = \Config\Services::request();
        if (!session()->get('is_logged_in')) return $this->response->setJSON(['error' => 'Auth']);

        $apiModel = new ApiModel();
        $aktivitasModel = new AktivitasModel();
        $nimTarget = session()->get('nim');
        $token = session()->get('token_kampus');

        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $sort    = $request->getGet('sort') ?? 'terbaru';
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        $raw_tugas = $apiModel->getTugas($token);
        $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        $all_tugas = [];
        $sekarang = time();

        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;
                $all_tugas[] = ['jenis' => 'API', 'judul' => $t['judul'], 'matkul' => $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum', 'waktu' => $t['waktu_selesai'], 'id' => $t['id'], 'is_done' => (bool)((isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0)), 'file_bukti' => null, 'timestamp' => strtotime($t['waktu_selesai'])];
            }
        }
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = ['jenis' => 'MANUAL', 'judul' => $m['nama_aktivitas'], 'matkul' => 'Kegiatan Pribadi', 'waktu' => $waktu_manual, 'id' => $m['id'], 'is_done' => (bool)($m['is_done'] ?? false), 'file_bukti' => $m['file_bukti'], 'timestamp' => strtotime($waktu_manual)];
        }

        // STATS GLOBAL
        $total_chart = count($all_tugas);
        $selesai_chart = 0;
        foreach ($all_tugas as $t) if ($t['is_done']) $selesai_chart++;
        $persen = ($total_chart > 0) ? round(($selesai_chart / $total_chart) * 100) : 0;

        // FILTER & SORT (Sama persis logic index)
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

        usort($all_tugas, function ($a, $b) use ($sort) {
            if ($sort == 'terlama') return $a['timestamp'] - $b['timestamp'];
            if ($sort == 'az') return strcasecmp($a['judul'], $b['judul']);
            if ($sort == 'za') return strcasecmp($b['judul'], $a['judul']);
            return $b['timestamp'] - $a['timestamp'];
        });

        $totalPages = ceil(count($all_tugas) / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        return $this->response->setJSON([
            'tugas' => array_values($tugas_tampil),
            'pager' => ['current' => $page, 'total' => $totalPages, 'next' => ($page < $totalPages) ? $page + 1 : null, 'prev' => ($page > 1) ? $page - 1 : null],
            'stats' => ['persen' => $persen, 'total_week' => $total_chart, 'done_week' => $selesai_chart]
        ]);
    }
}

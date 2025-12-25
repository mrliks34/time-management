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
        $filter = $request->getGet('filter');
        $sort = $request->getGet('sort') ?? 'terbaru';
        $page = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        $raw_tugas = $apiModel->getTugas($token);
        $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        $all_tugas = [];
        $sekarang = time();

        // VARS CHART MINGGUAN
        $startOfWeek = strtotime("monday this week");
        $endOfWeek   = strtotime("sunday this week 23:59:59");
        $dailyStats = ['Senin' => 0, 'Selasa' => 0, 'Rabu' => 0, 'Kamis' => 0, 'Jumat' => 0, 'Sabtu' => 0, 'Minggu' => 0];

        // GABUNG DATA
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                if (isset($t['waktu_selesai']) && strtotime($t['waktu_selesai']) < $sekarang) continue;
                $all_tugas[] = [
                    'jenis' => 'API',
                    'judul' => $t['judul'],
                    'matkul' => $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum',
                    'waktu' => $t['waktu_selesai'],
                    'id' => $t['id'],
                    'is_done' => (bool)((isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0)),
                    'file_bukti' => null,
                    'timestamp' => strtotime($t['waktu_selesai'])
                ];
            }
        }
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = [
                'jenis' => 'MANUAL',
                'judul' => $m['nama_aktivitas'],
                'matkul' => 'Kegiatan Pribadi',
                'waktu' => $waktu_manual,
                'id' => $m['id'],
                'is_done' => (bool)($m['is_done'] ?? false),
                'file_bukti' => $m['file_bukti'],
                'timestamp' => strtotime($waktu_manual)
            ];
        }

        // STATS
        $total_chart = count($all_tugas);
        $selesai_chart = 0;
        foreach ($all_tugas as $t) {
            if ($t['is_done']) {
                $selesai_chart++;
                // HITUNG CHART HARIAN (HANYA JIKA DONE + MINGGU INI)
                if ($t['timestamp'] >= $startOfWeek && $t['timestamp'] <= $endOfWeek) {
                    $hari = $this->getHariIndo(date('l', $t['timestamp']));
                    if (isset($dailyStats[$hari])) $dailyStats[$hari]++;
                }
            }
        }
        $persen = ($total_chart > 0) ? round(($selesai_chart / $total_chart) * 100) : 0;

        // FILTER & SORT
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

        $data = [
            'tugas' => $tugas_tampil,
            'pager' => ['current' => $page, 'total' => $totalPages, 'next' => ($page < $totalPages) ? $page + 1 : null, 'prev' => ($page > 1) ? $page - 1 : null, 'params' => "&search=$keyword&filter=$filter&sort=$sort"],
            'cv' => $cvModel->where('nim', $nimTarget)->first(),
            'stats' => ['persen' => $persen, 'total_week' => $total_chart, 'done_week' => $selesai_chart],
            'dailyStats' => array_values($dailyStats),
            'filters' => ['search' => $keyword, 'filter' => $filter ?? 'ALL', 'sort' => $sort]
        ];
        return view('dashboard_view', $data);
    }

    public function load_data()
    {
        // SET TIMEZONE
        date_default_timezone_set('Asia/Jakarta');

        if (!session()->get('is_logged_in')) return $this->response->setJSON(['error' => 'Unauthorized']);

        $request = \Config\Services::request();
        $apiModel = new \App\Models\ApiModel();
        $aktivitasModel = new \App\Models\AktivitasModel();

        // PARAMETER
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $sort    = $request->getGet('sort') ?? 'terbaru';
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        $token = session()->get('token_kampus');
        $nimTarget = session()->get('nim');

        // AMBIL DATA
        $raw_tugas = $apiModel->getTugas($token);
        $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();

        $all_tugas = [];
        $sekarang = time();

        // SETUP MINGGU INI (Senin 00:00 - Minggu 23:59)
        $startOfWeek = strtotime("monday this week 00:00:00");
        $endOfWeek   = strtotime("sunday this week 23:59:59");

        // Array Chart (0=Senin ... 6=Minggu)
        $dailyStats = [0, 0, 0, 0, 0, 0, 0];
        $dayIndexMap = ['Mon' => 0, 'Tue' => 1, 'Wed' => 2, 'Thu' => 3, 'Fri' => 4, 'Sat' => 5, 'Sun' => 6];

        // --- MERGE API ---
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                $time = isset($t['waktu_selesai']) ? strtotime($t['waktu_selesai']) : 0;
                // if ($time < $sekarang && $time > 0) continue;

                if ($time < $sekarang && $time > 0) {
                    if (date('Y-m', $time) !== date('Y-m', $sekarang)) {
                        continue; // Skip kalau bulan lalu
                    }
                }

                $is_done = (bool)((isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0));

                $all_tugas[] = [
                    'jenis' => 'API',
                    'judul' => $t['judul'],
                    'matkul' => $t['kelas_kuliah']['mata_kuliah']['nama'] ?? 'Kuliah Umum',
                    'waktu' => $t['waktu_selesai'],
                    'timestamp' => $time,
                    'is_done' => $is_done,
                    'id' => $t['id'],
                    'file_bukti' => null,
                    'finished_at' => null // API biasanya gak punya data kapan kita klik selesai
                ];
            }
        }

        // --- MERGE MANUAL ---
        foreach ($manual_tugas as $m) {
            $waktu_str = $m['tanggal'] . ' ' . $m['jam'];
            $time = strtotime($waktu_str);

            $all_tugas[] = [
                'jenis' => 'MANUAL',
                'judul' => $m['nama_aktivitas'],
                'matkul' => 'Kegiatan Pribadi',
                'waktu' => $waktu_str,
                'timestamp' => $time,
                'is_done' => (bool)($m['is_done'] ?? false),
                'id' => $m['id'],
                'file_bukti' => $m['file_bukti'],
                'finished_at' => $m['finished_at'] ?? null // AMBIL KOLOM BARU
            ];
        }

        // --- HITUNG LOGIKA CHART ---
        $total_active = count($all_tugas);
        $selesai_count = 0;

        foreach ($all_tugas as $t) {
            if ($t['is_done']) {
                $selesai_count++;

                // LOGIC: Kapan tugas ini dianggap "Masuk Chart Minggu Ini"?
                // 1. Jika ada 'finished_at' (Manual), pakai itu.
                // 2. Jika tidak ada (API), pakai deadline (timestamp).

                $waktuEksekusi = 0;
                if (!empty($t['finished_at'])) {
                    $waktuEksekusi = strtotime($t['finished_at']);
                } else {
                    $waktuEksekusi = $t['timestamp'];
                }

                // Cek Range Minggu Ini
                if ($waktuEksekusi >= $startOfWeek && $waktuEksekusi <= $endOfWeek) {
                    $dayName = date('D', $waktuEksekusi); // Mon, Tue...
                    if (isset($dayIndexMap[$dayName])) {
                        $idx = $dayIndexMap[$dayName];
                        $dailyStats[$idx]++;
                    }
                }
            }
        }

        $persen = ($total_active > 0) ? round(($selesai_count / $total_active) * 100) : 0;

        // --- FILTER & SORT & PAGE ---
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

        $totalItems = count($all_tugas);
        $totalPages = ceil($totalItems / $perPage);
        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        return $this->response->setJSON([
            'tugas' => array_values($tugas_tampil),
            'pager' => ['current' => $page, 'total' => $totalPages, 'prev' => ($page > 1) ? $page - 1 : null, 'next' => ($page < $totalPages) ? $page + 1 : null],
            'stats' => ['persen' => $persen, 'total_week' => $total_active, 'done_week' => $selesai_count],
            'dailyStats' => $dailyStats
        ]);
    }

    private function getHariIndo($day)
    {
        $days = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'];
        return $days[$day] ?? 'Senin';
    }
}

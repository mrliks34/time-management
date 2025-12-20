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

        // --- 1. AMBIL PARAMETER FILTER DARI URL ---
        $keyword = $request->getGet('search'); // ?search=...
        $filter  = $request->getGet('filter'); // ?filter=API atau MANUAL
        $sort    = $request->getGet('sort') ?? 'asc'; // ?sort=asc atau desc

        // --- 2. KAMUS MATKUL ---
        $kamus_matkul = [
            'IKM501' => 'Pemrograman SQL',
            'IKM502' => 'Inovasi Produk Perangkat Lunak',
            'IKM503' => 'Desain UI/UX',
            'IKM504' => 'Pemrograman Web',
            'IKM506' => 'Internet of Things',
        ];

        // --- 3. AMBIL DATA MENTAH ---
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

        // --- 4. GABUNG & OLAH DATA ---
        $final_tugas = [];
        $sekarang = time();

        // A. Proses Tugas API
        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {
                // Filter Basi
                if (isset($t['waktu_selesai'])) {
                    if (strtotime($t['waktu_selesai']) < $sekarang) continue;
                }

                // Ambil Nama Matkul
                $nama_api = $t['kelas_kuliah']['mata_kuliah']['nama'] ?? $t['mata_kuliah']['nama'] ?? null;
                $kode = $t['kelas_kuliah']['mata_kuliah']['kode'] ?? $t['id_mata_kuliah'] ?? 'UMUM';
                $nama_matkul_final = $nama_api ?? $kamus_matkul[$kode] ?? $kode;

                // Cek Status Selesai
                $is_done = (isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0);

                $final_tugas[] = [
                    'jenis'   => 'API', // Jenis Tugas Kuliah
                    'judul'   => $t['judul'],
                    'matkul'  => $nama_matkul_final,
                    'waktu'   => $t['waktu_selesai'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                    'id'      => $t['id'],
                    'is_done' => $is_done,
                    'file_bukti' => null
                ];
            }
        }

        // B. Proses Tugas Manual
        foreach ($manual_tugas as $m) {
            $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];
            if (strtotime($waktu_manual) < $sekarang) continue;

            $final_tugas[] = [
                'jenis'   => 'MANUAL', // Jenis Kegiatan Pribadi
                'judul'   => $m['nama_aktivitas'],
                'matkul'  => 'Kegiatan Pribadi',
                'waktu'   => $waktu_manual,
                'id'      => $m['id'],
                'is_done' => false,
                'file_bukti' => $m['file_bukti']
            ];
        }

        // --- 5. IMPLEMENTASI FITUR POINT 4 (SEARCH, FILTER, SORT) ---

        // A. FILTERING (Berdasarkan Jenis)
        if ($filter) {
            $final_tugas = array_filter($final_tugas, function ($item) use ($filter) {
                return $item['jenis'] == $filter;
            });
        }

        // B. SEARCHING (Pencarian Judul)
        if ($keyword) {
            $final_tugas = array_filter($final_tugas, function ($item) use ($keyword) {
                // Cari text di Judul ATAU di Matkul (Case Insensitive)
                return stripos($item['judul'], $keyword) !== false || stripos($item['matkul'], $keyword) !== false;
            });
        }

        // C. SORTING (Pengurutan Waktu)
        usort($final_tugas, function ($a, $b) use ($sort) {
            $t1 = strtotime($a['waktu']);
            $t2 = strtotime($b['waktu']);
            return ($sort == 'asc') ? ($t1 - $t2) : ($t2 - $t1);
        });

        // --- 6. PAGINATION & DATA FINAL ---
        $page = $request->getVar('page') ? (int)$request->getVar('page') : 1;
        $perPage = 10;
        $total = count($final_tugas);
        $offset = ($page - 1) * $perPage;

        $tugas_tampil = array_slice($final_tugas, $offset, $perPage);

        $pager_info = [
            'current_page' => $page,
            'total_pages'  => ceil($total / $perPage),
            'has_next'     => ($offset + $perPage) < $total,
            'has_prev'     => $page > 1,
            // Kirim parameter pencarian ke view biar pas pindah halaman search-nya gak ilang
            'params'       => "&search=$keyword&filter=$filter&sort=$sort"
        ];

        // Stats Chart
        $total_mingguan = 0;
        $selesai_mingguan = 0;
        foreach ($final_tugas as $ft) {
            if ((strtotime($ft['waktu']) - $sekarang) < 604800) {
                $total_mingguan++;
                if ($ft['is_done']) $selesai_mingguan++;
            }
        }
        $persen = ($total_mingguan > 0) ? round(($selesai_mingguan / $total_mingguan) * 100) : 0;

        $data = [
            'tugas' => $tugas_tampil,
            'pager' => $pager_info,
            'cv'    => $cvModel->where('nim', $nimTarget)->first() ?? ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null],
            'stats' => ['persen' => $persen],
            // Kirim data filter ke View biar inputnya keisi
            'filter_data' => ['keyword' => $keyword, 'filter' => $filter, 'sort' => $sort]
        ];

        return view('dashboard_view', $data);
    }
}

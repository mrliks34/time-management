<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // 1. CEK LOGIN (Kalau login, lempar ke dashboard)
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $request = \Config\Services::request();
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10; // SYARAT POIN 4C

        // --- 2. DATA DUMMY CV (POIN 2B & 2C) ---
        $dummyCV = [
            'nama' => 'Contoh Mahasiswa',
            'nim'  => '00000000',
            'prodi' => 'Teknik Informatika',
            'kampus' => 'Universitas Yatsi Madani',
            'email' => 'contoh@student.uym.ac.id',
            'hp' => '0812-3456-7890',
            'alamat' => 'Jl. Percontohan No. 1, Tangerang',
            'tentang' => 'Halo! Ini adalah contoh tampilan Public. Silakan Login untuk melihat data asli.',
            'foto' => 'https://ui-avatars.com/api/?name=Contoh+CV&background=random&color=fff&size=256',
            'pendidikan' => [
                ['tahun' => '2020 - Sekarang', 'sekolah' => 'Universitas Yatsi Madani', 'jurusan' => 'S1 Ilmu Komputer'],
                ['tahun' => '2017 - 2020', 'sekolah' => 'SMK Teknologi', 'jurusan' => 'RPL']
            ],
            'skill' => ['HTML', 'CSS', 'CodeIgniter 4', 'Public Speaking'],
            'organisasi' => [['tahun' => '2021', 'nama' => 'BEM UYM', 'jabatan' => 'Anggota']]
        ];

        // --- 3. DATA DUMMY AKTIVITAS (POIN 2A) ---
        // Kita generate 30 data dummy biar Pagination kelihatan jalan
        $dummyAktivitas = [];
        for ($i = 1; $i <= 30; $i++) {
            $dummyAktivitas[] = [
                'id' => $i,
                'waktu' => date('Y-m-d H:i', strtotime("-$i days")),
                'nama' => "Contoh Aktivitas Harian Ke-$i",
                'keterangan' => ($i % 2 == 0) ? 'Tugas Kuliah' : 'Kegiatan Pribadi'
            ];
        }

        // --- 4. LOGIC SEARCH & FILTER (POIN 4A & 4B) ---
        // (Simulasi filter array manual karena gak pake database)
        if ($keyword) {
            $dummyAktivitas = array_filter($dummyAktivitas, function ($a) use ($keyword) {
                return stripos($a['nama'], $keyword) !== false;
            });
        }
        if ($filter && $filter != 'ALL') {
            $dummyAktivitas = array_filter($dummyAktivitas, function ($a) use ($filter) {
                return $a['keterangan'] == $filter;
            });
        }

        // --- 5. LOGIC PAGINATION (POIN 4C) ---
        $totalItems = count($dummyAktivitas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($dummyAktivitas, $offset, $perPage);

        $data = [
            'cv' => $dummyCV,
            'tugas' => $tugas_tampil, // Kirim data aktivitas
            'pager' => [ // Kirim data pagination
                'current' => $page,
                'total' => $totalPages,
                'next' => ($page < $totalPages) ? $page + 1 : null,
                'prev' => ($page > 1) ? $page - 1 : null,
                'params' => "&search=$keyword&filter=$filter"
            ],
            'filters' => ['search' => $keyword, 'filter' => $filter ?? 'ALL']
        ];

        return view('cv_public_view', $data);
    }
}

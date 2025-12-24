<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $request = \Config\Services::request();
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $sort    = $request->getGet('sort') ?? 'terbaru';
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // DATA DUMMY (SAMA SEPERTI SEBELUMNYA TAPI DITAMBAH DESKRIPSI DI PENDIDIKAN)
        $dummyCV = [
            'nama' => 'Contoh Mahasiswa',
            'nim' => '00000000',
            'email' => 'contoh@student.uym.ac.id',
            'no_hp' => '0812-3456-7890',
            'alamat' => 'Jl. Percontohan No. 1, Tangerang',
            'deskripsi' => 'Halo! Ini adalah contoh tampilan Public CV.',
            'foto' => 'https://ui-avatars.com/api/?name=Contoh+CV&background=0D6EFD&color=fff&size=256',
            'pendidikan' => [
                ['jenjang' => 'S1', 'nama_sekolah' => 'Universitas Yatsi Madani', 'jurusan' => 'Ilmu Komputer', 'tahun_masuk' => '2022', 'tahun_lulus' => 'Sekarang', 'deskripsi' => 'Aktif dalam Himpunan Mahasiswa dan Asisten Lab.'],
                ['jenjang' => 'SMK', 'nama_sekolah' => 'SMK Teknologi', 'jurusan' => 'RPL', 'tahun_masuk' => '2019', 'tahun_lulus' => '2022', 'deskripsi' => 'Juara 1 Lomba Web Design Tingkat Kota.']
            ],
            'pengalaman' => [['posisi' => 'Freelance', 'perusahaan' => 'Fiverr', 'tahun_masuk' => '2023', 'tahun_keluar' => 'Sekarang', 'deskripsi' => 'Project web UMKM.']],
            'skill' => [['nama_skill' => 'HTML & CSS'], ['nama_skill' => 'PHP CI4']]
        ];

        // DUMMY AKTIVITAS
        $dummyAktivitas = [];
        $titles = ['Jogging Pagi', 'Belajar Coding', 'Meeting', 'Desain UI', 'Reading Book'];
        for ($i = 1; $i <= 15; $i++) {
            $waktu = date('Y-m-d H:i', strtotime("-$i days"));
            $dummyAktivitas[] = [
                'jenis' => ($i % 2 == 0) ? 'Kegiatan Pribadi' : 'Tugas Kuliah', // Campur biar filter kelihatan
                'nama'  => $titles[array_rand($titles)] . " #$i",
                'waktu' => $waktu,
                'file'  => null,
                'timestamp' => strtotime($waktu)
            ];
        }

        // FILTER LOGIC
        if ($keyword) {
            $dummyAktivitas = array_filter($dummyAktivitas, function ($a) use ($keyword) {
                return stripos($a['nama'], $keyword) !== false;
            });
        }
        if ($filter && $filter != 'ALL') {
            $dummyAktivitas = array_filter($dummyAktivitas, function ($a) use ($filter) {
                return $a['jenis'] == $filter;
            });
        }

        // SORTING LOGIC
        usort($dummyAktivitas, function ($a, $b) use ($sort) {
            if ($sort == 'terlama') return $a['timestamp'] - $b['timestamp'];
            if ($sort == 'az') return strcasecmp($a['nama'], $b['nama']);
            if ($sort == 'za') return strcasecmp($b['nama'], $a['nama']);
            return $b['timestamp'] - $a['timestamp'];
        });

        // PAGINATION
        $totalItems = count($dummyAktivitas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($dummyAktivitas, $offset, $perPage);

        $data = [
            'cv' => $dummyCV,
            'tugas' => $tugas_tampil,
            'pager' => ['current' => $page, 'total' => $totalPages, 'next' => ($page < $totalPages) ? $page + 1 : null, 'prev' => ($page > 1) ? $page - 1 : null, 'params' => "&search=$keyword&filter=$filter&sort=$sort"],
            'filters' => ['search' => $keyword, 'filter' => $filter ?? 'ALL', 'sort' => $sort]
        ];

        return view('cv_public_view', $data);
    }
}

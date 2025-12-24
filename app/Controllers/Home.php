<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // 1. CEK LOGIN (Kalau user asli login, lempar ke dashboard aja)
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        $request = \Config\Services::request();
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // 2. DATA DUMMY CV (DISAMAKAN DENGAN STRUKTUR DATABASE BARU)
        $dummyCV = [
            'nama'      => 'Contoh Mahasiswa',
            'nim'       => '00000000',
            'email'     => 'contoh@student.uym.ac.id',
            'no_hp'     => '0812-3456-7890',
            'alamat'    => 'Jl. Percontohan No. 1, Tangerang',
            'deskripsi' => 'Halo! Ini adalah contoh tampilan Public CV. Saya adalah mahasiswa teknik informatika yang gemar ngoding sambil ngopi. Silakan Login untuk mengedit data asli Anda.',
            'foto'      => 'https://ui-avatars.com/api/?name=Contoh+CV&background=0D6EFD&color=fff&size=256',

            // Dummy Pendidikan
            'pendidikan' => [
                [
                    'jenjang' => 'S1',
                    'nama_sekolah' => 'Universitas Yatsi Madani',
                    'jurusan' => 'Ilmu Komputer',
                    'tahun_masuk' => '2022',
                    'tahun_lulus' => 'Sekarang'
                ],
                [
                    'jenjang' => 'SMK',
                    'nama_sekolah' => 'SMK Teknologi',
                    'jurusan' => 'RPL',
                    'tahun_masuk' => '2019',
                    'tahun_lulus' => '2022'
                ]
            ],

            // Dummy Pengalaman (BARU)
            'pengalaman' => [
                [
                    'posisi' => 'Freelance Web Dev',
                    'perusahaan' => 'Fiverr International',
                    'tahun_masuk' => '2023',
                    'tahun_keluar' => 'Sekarang',
                    'deskripsi' => 'Mengerjakan berbagai projek website UMKM menggunakan CodeIgniter 4 dan Bootstrap.'
                ],
                [
                    'posisi' => 'Ketua Divisi IT',
                    'perusahaan' => 'Himpunan Mahasiswa',
                    'tahun_masuk' => '2022',
                    'tahun_keluar' => '2023',
                    'deskripsi' => 'Bertanggung jawab mengelola website himpunan dan mengadakan workshop teknologi.'
                ]
            ],

            // Dummy Skill (BARU)
            'skill' => [
                ['nama_skill' => 'HTML & CSS'],
                ['nama_skill' => 'PHP CodeIgniter 4'],
                ['nama_skill' => 'Public Speaking'],
                ['nama_skill' => 'Manajemen Waktu']
            ]
        ];

        // 3. DUMMY AKTIVITAS
        $dummyAktivitas = [];
        $aktivitasList = ['Jogging Pagi', 'Belajar Coding', 'Meeting Organisasi', 'Baca Buku', 'Desain Poster'];

        for ($i = 1; $i <= 10; $i++) {
            $dummyAktivitas[] = [
                'jenis' => 'Kegiatan Pribadi', // SEMUA PRIBADI
                'nama'  => $aktivitasList[array_rand($aktivitasList)],
                'waktu' => date('Y-m-d H:i', strtotime("-$i days")),
                'file'  => null, // Bisa diisi URL gambar kalau mau
                'timestamp' => time() - ($i * 86400)
            ];
        }

        // Logic Filter Dummy
        if ($keyword) {
            $dummyAktivitas = array_filter($dummyAktivitas, function ($a) use ($keyword) {
                return stripos($a['nama'], $keyword) !== false;
            });
        }

        // Logic Pagination Dummy
        $totalItems = count($dummyAktivitas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($dummyAktivitas, $offset, $perPage);

        $data = [
            'cv' => $dummyCV,
            'tugas' => $tugas_tampil,
            'pager' => [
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

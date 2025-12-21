<?php

namespace App\Controllers;

use App\Models\CvModel;
use App\Models\PendidikanModel; // Tambah ini

class Profil extends BaseController
{
    public function edit()
    {
        $cvModel = new CvModel();
        $pendidikanModel = new PendidikanModel(); // Load Model Pendidikan

        $nim = session()->get('nim');

        // 1. Ambil Data CV
        $data['cv'] = $cvModel->where('nim', $nim)->first();
        if (!$data['cv']) {
            $data['cv'] = ['nim' => $nim, 'nama' => $nim, 'email' => '', 'no_hp' => '', 'alamat' => '', 'deskripsi' => '', 'foto' => null];
        }

        // 2. Ambil Data Pendidikan (Diurutkan dari tahun terbaru)
        $data['pendidikan'] = $pendidikanModel->where('nim', $nim)
            ->orderBy('tahun_lulus', 'DESC')
            ->findAll();

        return view('form_profil', $data);
    }

    public function update()
    {
        // ... (Logic Update Biodata SAMA SEPERTI SEBELUMNYA) ...
        // Biar hemat tempat, copy paste aja fungsi update() yang tadi siang kamu buat.
        // Atau kalau mau saya tulis ulang full-nya bilang aja ya.

        // COPY DARI CODE SEBELUMNYA UNTUK FUNGSI UPDATE()
        $cvModel = new CvModel();
        $nim = session()->get('nim');
        $oldData = $cvModel->where('nim', $nim)->first();
        $id = $oldData['id'] ?? null;

        $updateData = [
            'nim'       => $nim,
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'no_hp'     => $this->request->getPost('no_hp'),
            'alamat'    => $this->request->getPost('alamat'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        $fileFoto = $this->request->getFile('foto_upload');
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $newName = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $newName);
            $updateData['foto'] = base_url('uploads/' . $newName);
        }

        if ($id) {
            $cvModel->update($id, $updateData);
        } else {
            $cvModel->save($updateData);
        }

        return redirect()->to('/profil/edit')->with('success', 'Biodata berhasil diupdate!');
    }

    // --- FITUR BARU: TAMBAH PENDIDIKAN ---
    public function add_pendidikan()
    {
        $pendidikanModel = new PendidikanModel();

        $pendidikanModel->save([
            'nim'          => session()->get('nim'),
            'jenjang'      => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'jurusan'      => $this->request->getPost('jurusan'),
            'tahun_masuk'  => $this->request->getPost('tahun_masuk'),
            'tahun_lulus'  => $this->request->getPost('tahun_lulus'),
        ]);

        return redirect()->to('/profil/edit')->with('success', 'Riwayat pendidikan ditambah!');
    }

    // --- FITUR BARU: HAPUS PENDIDIKAN ---
    public function delete_pendidikan($id)
    {
        $pendidikanModel = new PendidikanModel();
        $pendidikanModel->delete($id);
        return redirect()->to('/profil/edit')->with('success', 'Data pendidikan dihapus!');
    }

    // --- FITUR BARU: UPDATE PENDIDIKAN (Buat Tombol Edit) ---
    public function update_pendidikan($id)
    {
        $pendidikanModel = new \App\Models\PendidikanModel();

        $pendidikanModel->update($id, [
            'jenjang'      => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'jurusan'      => $this->request->getPost('jurusan'),
            'tahun_masuk'  => $this->request->getPost('tahun_masuk'),
            'tahun_lulus'  => $this->request->getPost('tahun_lulus'),
        ]);

        return redirect()->to('/profil/edit')->with('success', 'Data pendidikan diperbarui!');
    }

    public function index()
    {
        $cvModel = new CvModel();
        $pendidikanModel = new \App\Models\PendidikanModel();
        $nim = session()->get('nim');

        // Ambil data untuk ditampilkan
        $data = [
            'cv' => $cvModel->where('nim', $nim)->first(),
            'pendidikan' => $pendidikanModel->where('nim', $nim)->orderBy('tahun_lulus', 'DESC')->findAll()
        ];

        return view('cv_view', $data);
    }

    // Update fungsi tampil() biar ngirim data aktivitas juga
    public function tampil($nimTarget = null)
    {
        $cvModel = new CvModel();
        $pendidikanModel = new \App\Models\PendidikanModel();
        $aktivitasModel = new \App\Models\AktivitasModel();
        $request = \Config\Services::request(); // Butuh ini buat Search/Filter

        if ($nimTarget == null) $nimTarget = session()->get('nim');
        if ($nimTarget == null) return redirect()->to('/dashboard');

        // 1. AMBIL DATA DASAR CV
        $cvData = $cvModel->where('nim', $nimTarget)->first();

        // Cek kalau CV belum dibuat
        if (!$cvData) {
            $cvData = [
                'nama' => 'Mahasiswa',
                'nim' => $nimTarget,
                'foto' => null,
                'pendidikan' => [], // Inisialisasi array kosong biar gak error
                'organisasi' => [],
                'skill' => []
            ];
        }

        // 2. AMBIL PENDIDIKAN & MASUKKAN KE DALAM ARRAY CV (FIX DISINI) ✅
        // View mengharapkan $cv['pendidikan'], bukan $pendidikan terpisah.
        $cvData['pendidikan'] = $pendidikanModel->where('nim', $nimTarget)
            ->orderBy('tahun_lulus', 'DESC')
            ->findAll();

        // 3. AMBIL AKTIVITAS (DAN FORMAT BIAR SESUAI VIEW) ✅
        // View mengharapkan variabel bernama 'tugas', bukan 'aktivitas'.
        // Kita juga perlu fitur Search & Filter sesuai syarat PDF.

        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        // Ambil dari Database
        $rawAktivitas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        $tugasFormatted = [];

        foreach ($rawAktivitas as $a) {
            $waktu = $a['tanggal'] . ' ' . $a['jam'];
            $tugasFormatted[] = [
                'jenis' => 'Kegiatan Pribadi', // Label manual
                'nama'  => $a['nama_aktivitas'], // Mapping nama kolom DB ke View
                'waktu' => $waktu,
                'keterangan' => 'Pribadi',
                'timestamp' => strtotime($waktu)
            ];
        }

        // Filter & Search Logic (Sama kayak Dashboard)
        if ($keyword) {
            $tugasFormatted = array_filter($tugasFormatted, function ($item) use ($keyword) {
                return stripos($item['nama'], $keyword) !== false;
            });
        }

        // Sorting
        usort($tugasFormatted, function ($a, $b) {
            return $a['timestamp'] - $b['timestamp'];
        });

        // Pagination Manual
        $totalItems = count($tugasFormatted);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugasFinal = array_slice($tugasFormatted, $offset, $perPage);

        // 4. KIRIM KE VIEW
        $data = [
            'cv' => $cvData,         // Di dalamnya sudah ada ['pendidikan']
            'tugas' => $tugasFinal,  // Namanya 'tugas' biar cocok sama View
            'pager' => [             // Butuh ini biar tombol Next/Prev gak error
                'current' => $page,
                'total' => $totalPages,
                'next' => ($page < $totalPages) ? $page + 1 : null,
                'prev' => ($page > 1) ? $page - 1 : null,
                'params' => "&search=$keyword&filter=$filter"
            ],
            'filters' => ['search' => $keyword, 'filter' => $filter ?? 'ALL']
        ];

        return view('cv_view', $data);
    }
}

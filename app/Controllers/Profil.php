<?php

namespace App\Controllers;

use App\Models\CvModel;
use App\Models\PendidikanModel;
use App\Models\AktivitasModel;
use App\Models\PengalamanModel; // Baru
use App\Models\SkillModel;      // Baru

class Profil extends BaseController
{
    // --- HALAMAN EDIT PROFIL ---
    public function edit()
    {
        $nim = session()->get('nim');
        $cvModel = new CvModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $skillModel = new SkillModel();

        // Ambil Data CV
        $data['cv'] = $cvModel->where('nim', $nim)->first();
        if (!$data['cv']) {
            $data['cv'] = ['nim' => $nim, 'nama' => $nim, 'email' => '', 'no_hp' => '', 'alamat' => '', 'deskripsi' => '', 'foto' => null];
        }

        // Ambil Data Lainnya
        $data['pendidikan'] = $pendidikanModel->where('nim', $nim)->orderBy('tahun_lulus', 'DESC')->findAll();
        $data['pengalaman'] = $pengalamanModel->where('nim', $nim)->orderBy('tahun_masuk', 'DESC')->findAll();
        $data['skill']      = $skillModel->where('nim', $nim)->findAll();

        return view('form_profil', $data);
    }

    // --- UPDATE BIODATA ---
    public function update()
    {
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

        if ($id) $cvModel->update($id, $updateData);
        else $cvModel->save($updateData);

        return redirect()->to('/profil/edit')->with('success', 'Biodata berhasil diupdate!');
    }

    // --- CRUD PENDIDIKAN ---
    public function add_pendidikan()
    {
        $model = new PendidikanModel();
        $model->save([
            'nim' => session()->get('nim'),
            'jenjang' => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'jurusan' => $this->request->getPost('jurusan'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
        ]);
        return redirect()->to('/profil/edit');
    }
    public function delete_pendidikan($id)
    {
        (new PendidikanModel())->delete($id);
        return redirect()->to('/profil/edit');
    }

    // --- CRUD PENGALAMAN KERJA (BARU) ---
    public function add_pengalaman()
    {
        $model = new PengalamanModel();
        $model->save([
            'nim' => session()->get('nim'),
            'posisi' => $this->request->getPost('posisi'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_keluar' => $this->request->getPost('tahun_keluar'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ]);
        return redirect()->to('/profil/edit');
    }
    public function delete_pengalaman($id)
    {
        (new PengalamanModel())->delete($id);
        return redirect()->to('/profil/edit');
    }

    // --- CRUD SKILL (BARU) ---
    public function add_skill()
    {
        $model = new SkillModel();
        $model->save([
            'nim' => session()->get('nim'),
            'nama_skill' => $this->request->getPost('nama_skill')
        ]);
        return redirect()->to('/profil/edit');
    }
    public function delete_skill($id)
    {
        (new SkillModel())->delete($id);
        return redirect()->to('/profil/edit');
    }

    // --- HALAMAN TAMPIL CV (FRONTEND) ---
    public function tampil($nimTarget = null)
    {
        $request = \Config\Services::request();
        if ($nimTarget == null) $nimTarget = session()->get('nim');
        if ($nimTarget == null) return redirect()->to('/dashboard');

        // Load Semua Model
        $cvModel = new CvModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $skillModel = new SkillModel();
        $aktivitasModel = new AktivitasModel();

        // 1. DATA CV
        $cvData = $cvModel->where('nim', $nimTarget)->first();
        if (!$cvData) {
            $cvData = ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null, 'pendidikan' => [], 'pengalaman' => [], 'skill' => []];
        }

        // 2. MASUKKAN DATA RELASI KE CV
        $cvData['pendidikan'] = $pendidikanModel->where('nim', $nimTarget)->orderBy('tahun_lulus', 'DESC')->findAll();
        $cvData['pengalaman'] = $pengalamanModel->where('nim', $nimTarget)->orderBy('tahun_masuk', 'DESC')->findAll();
        $cvData['skill']      = $skillModel->where('nim', $nimTarget)->findAll();

        // 3. LOGIC AKTIVITAS (FIX PAGINATION 11 -> 1)
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        // FIX: Pastikan page default 1 kalo gak ada
        $page    = (int)($request->getGet('page') ?? 1);
        if ($page < 1) $page = 1;
        $perPage = 10;

        $rawAktivitas = $aktivitasModel->where('nim', $nimTarget)->orderBy('tanggal', 'DESC')->orderBy('jam', 'DESC')->findAll();
        $tugasFormatted = [];

        foreach ($rawAktivitas as $a) {
            $tugasFormatted[] = [
                'jenis' => 'Kegiatan Pribadi',
                'nama'  => $a['nama_aktivitas'],
                'waktu' => $a['tanggal'] . ' ' . $a['jam'],
                'keterangan' => 'Pribadi',
                'timestamp' => strtotime($a['tanggal'] . ' ' . $a['jam'])
            ];
        }

        // Filter
        if ($keyword) {
            $tugasFormatted = array_filter($tugasFormatted, function ($item) use ($keyword) {
                return stripos($item['nama'], $keyword) !== false;
            });
        }

        // Pagination Logic
        $totalItems = count($tugasFormatted);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugasFinal = array_slice($tugasFormatted, $offset, $perPage);

        $data = [
            'cv' => $cvData,
            'tugas' => $tugasFinal,
            'pager' => [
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

<?php

namespace App\Controllers;

use App\Models\CvModel;
use App\Models\PendidikanModel;
use App\Models\AktivitasModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel;
// USE API MODEL DIHAPUS KARENA GAK DIPAKE DI CV

class Profil extends BaseController
{
    // --- HALAMAN EDIT (SAMA KAYAK SEBELUMNYA) ---
    public function edit()
    {
        $nim = session()->get('nim');
        $data['cv'] = (new CvModel())->where('nim', $nim)->first();
        if (!$data['cv']) $data['cv'] = ['nim' => $nim, 'nama' => $nim, 'email' => '', 'no_hp' => '', 'alamat' => '', 'deskripsi' => '', 'foto' => null];

        $data['pendidikan'] = (new PendidikanModel())->where('nim', $nim)->orderBy('tahun_lulus', 'DESC')->findAll();
        $data['pengalaman'] = (new PengalamanModel())->where('nim', $nim)->orderBy('tahun_masuk', 'DESC')->findAll();
        $data['skill']      = (new SkillModel())->where('nim', $nim)->findAll();

        return view('form_profil', $data);
    }

    // --- FUNGSI UPDATE & SAVE (SAMA KAYAK SEBELUMNYA) ---
    public function update()
    {
        $model = new CvModel();
        $nim = session()->get('nim');
        $old = $model->where('nim', $nim)->first();
        $data = [
            'nim' => $nim,
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];
        $file = $this->request->getFile('foto_upload');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $name = $file->getRandomName();
            $file->move('uploads', $name);
            $data['foto'] = base_url('uploads/' . $name);
        }
        if ($old) $model->update($old['id'], $data);
        else $model->save($data);
        return redirect()->to('/profil/edit')->with('success', 'Disimpan!');
    }

    public function save_pendidikan()
    {
        $model = new PendidikanModel();
        $data = [
            'nim' => session()->get('nim'),
            'jenjang' => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'jurusan' => $this->request->getPost('jurusan'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
        ];
        $id = $this->request->getPost('id_pendidikan');
        if ($id) $model->update($id, $data);
        else $model->save($data);
        return redirect()->to('/profil/edit');
    }
    public function delete_pendidikan($id)
    {
        (new PendidikanModel())->delete($id);
        return redirect()->to('/profil/edit');
    }

    public function save_pengalaman()
    {
        $model = new PengalamanModel();
        $data = [
            'nim' => session()->get('nim'),
            'posisi' => $this->request->getPost('posisi'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_keluar' => $this->request->getPost('tahun_keluar'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];
        $id = $this->request->getPost('id_pengalaman');
        if ($id) $model->update($id, $data);
        else $model->save($data);
        return redirect()->to('/profil/edit');
    }
    public function delete_pengalaman($id)
    {
        (new PengalamanModel())->delete($id);
        return redirect()->to('/profil/edit');
    }

    public function add_skill()
    {
        (new SkillModel())->save(['nim' => session()->get('nim'), 'nama_skill' => $this->request->getPost('nama_skill')]);
        return redirect()->to('/profil/edit');
    }
    public function delete_skill($id)
    {
        (new SkillModel())->delete($id);
        return redirect()->to('/profil/edit');
    }


    // --- TAMPIL CV (INI YANG DIUBAH) ---
    public function tampil($nimTarget = null)
    {
        $request = \Config\Services::request();
        if ($nimTarget == null) $nimTarget = session()->get('nim');
        if ($nimTarget == null) return redirect()->to('/dashboard');

        // 1. DATA DASAR
        $cvData = (new CvModel())->where('nim', $nimTarget)->first();
        if (!$cvData) $cvData = ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null, 'pendidikan' => [], 'pengalaman' => [], 'skill' => []];

        $cvData['pendidikan'] = (new PendidikanModel())->where('nim', $nimTarget)->orderBy('id', 'DESC')->findAll();
        $cvData['pengalaman'] = (new PengalamanModel())->where('nim', $nimTarget)->orderBy('id', 'DESC')->findAll();
        $cvData['skill']      = (new SkillModel())->where('nim', $nimTarget)->findAll();

        // 2. AKTIVITAS (CUMA DARI DB / MANUAL)
        // API SAYA HAPUS DARI SINI
        $aktivitasModel = new AktivitasModel();
        $rawDB = $aktivitasModel->where('nim', $nimTarget)->orderBy('tanggal', 'DESC')->orderBy('jam', 'DESC')->findAll();

        $tugasFormatted = [];
        foreach ($rawDB as $a) {
            $tugasFormatted[] = [
                'jenis' => 'Kegiatan Pribadi',
                'nama'  => $a['nama_aktivitas'],
                'waktu' => $a['tanggal'] . ' ' . $a['jam'],
                // Pastikan path gambarnya benar (tanpa 'uploads/' kalau di view udah pake)
                // Kita kirim nama filenya aja
                'file'  => $a['file_bukti'],
                'timestamp' => strtotime($a['tanggal'] . ' ' . $a['jam'])
            ];
        }

        // Filter Search
        $keyword = $request->getGet('search');
        if ($keyword) {
            $tugasFormatted = array_filter($tugasFormatted, function ($item) use ($keyword) {
                return stripos($item['nama'], $keyword) !== false;
            });
        }

        // Pagination Manual
        $page = (int)($request->getGet('page') ?? 1);
        if ($page < 1) $page = 1;
        $perPage = 10;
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
                'params' => "&search=$keyword"
            ],
            'filters' => ['search' => $keyword]
        ];

        return view('cv_view', $data);
    }
}

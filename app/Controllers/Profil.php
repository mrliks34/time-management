<?php

namespace App\Controllers;

use App\Models\CvModel;
use App\Models\PendidikanModel;
use App\Models\AktivitasModel;
use App\Models\PengalamanModel;
use App\Models\SkillModel;
// ApiModel GAK DIPAKE DI SINI BIAR CEPET

class Profil extends BaseController
{
    // --- HALAMAN EDIT ---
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

    // --- LOGIC CRUD (SAMA KAYAK SEBELUMNYA) ---
    public function update()
    {
        $m = new CvModel();
        $n = session()->get('nim');
        $d = ['nim' => $n, 'nama' => $this->request->getPost('nama'), 'email' => $this->request->getPost('email'), 'no_hp' => $this->request->getPost('no_hp'), 'alamat' => $this->request->getPost('alamat'), 'deskripsi' => $this->request->getPost('deskripsi')];
        $f = $this->request->getFile('foto_upload');
        if ($f && $f->isValid() && !$f->hasMoved()) {
            $nm = $f->getRandomName();
            $f->move('uploads', $nm);
            $d['foto'] = base_url('uploads/' . $nm);
        }
        $o = $m->where('nim', $n)->first();
        if ($o) $m->update($o['id'], $d);
        else $m->save($d);
        return redirect()->to('/profil/edit');
    }
    public function save_pendidikan()
    {
        $m = new PendidikanModel();
        $d = ['nim' => session()->get('nim'), 'jenjang' => $this->request->getPost('jenjang'), 'nama_sekolah' => $this->request->getPost('nama_sekolah'), 'jurusan' => $this->request->getPost('jurusan'), 'tahun_masuk' => $this->request->getPost('tahun_masuk'), 'tahun_lulus' => $this->request->getPost('tahun_lulus')];
        $id = $this->request->getPost('id_pendidikan');
        if ($id) $m->update($id, $d);
        else $m->save($d);
        return redirect()->to('/profil/edit');
    }
    public function delete_pendidikan($id)
    {
        (new PendidikanModel())->delete($id);
        return redirect()->to('/profil/edit');
    }
    public function save_pengalaman()
    {
        $m = new PengalamanModel();
        $d = ['nim' => session()->get('nim'), 'posisi' => $this->request->getPost('posisi'), 'perusahaan' => $this->request->getPost('perusahaan'), 'tahun_masuk' => $this->request->getPost('tahun_masuk'), 'tahun_keluar' => $this->request->getPost('tahun_keluar'), 'deskripsi' => $this->request->getPost('deskripsi')];
        $id = $this->request->getPost('id_pengalaman');
        if ($id) $m->update($id, $d);
        else $m->save($d);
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


    // --- FUNGSI TAMPIL (VERSI CPT TANPA API) ---
    public function tampil($nimTarget = null)
    {
        $request = \Config\Services::request();
        // Kalau tidak ada parameter NIM, pake NIM yang sedang login
        if ($nimTarget == null) $nimTarget = session()->get('nim');

        // Kalau masih null (gak login & gak ada param), lempar ke login
        if ($nimTarget == null) return redirect()->to('/auth/login');

        // 1. DATA CV
        $cvData = (new CvModel())->where('nim', $nimTarget)->first();
        if (!$cvData) {
            $cvData = ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null, 'pendidikan' => [], 'pengalaman' => [], 'skill' => []];
        }

        $cvData['pendidikan'] = (new PendidikanModel())->where('nim', $nimTarget)->orderBy('tahun_lulus', 'DESC')->findAll();
        $cvData['pengalaman'] = (new PengalamanModel())->where('nim', $nimTarget)->orderBy('tahun_masuk', 'DESC')->findAll();
        $cvData['skill']      = (new SkillModel())->where('nim', $nimTarget)->findAll();

        // 2. DATA AKTIVITAS (HANYA MANUAL - SUPAYA CEPAT & GAK LOADING)
        $keyword = $request->getGet('search');
        $filter  = $request->getGet('filter');
        $page    = (int)($request->getGet('page') ?? 1);
        $perPage = 10;

        $aktivitasModel = new AktivitasModel();
        // Ambil data manual dari database
        $manual_tugas = $aktivitasModel->where('nim', $nimTarget)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'DESC')
            ->findAll();

        $all_tugas = [];
        foreach ($manual_tugas as $m) {
            $waktu = $m['tanggal'] . ' ' . $m['jam'];
            $all_tugas[] = [
                'jenis' => 'Kegiatan Pribadi',
                'nama'  => $m['nama_aktivitas'],
                'waktu' => $waktu,
                'file'  => $m['file_bukti'], // INI SUDAH FULL URL DARI DB
                'timestamp' => strtotime($waktu)
            ];
        }

        // 3. FILTERING
        if ($keyword) {
            $all_tugas = array_filter($all_tugas, function ($item) use ($keyword) {
                return stripos($item['nama'], $keyword) !== false;
            });
        }
        // Filter Dropdown
        if ($filter && $filter != 'ALL') {
            $all_tugas = array_filter($all_tugas, function ($item) use ($filter) {
                return $item['jenis'] == $filter;
            });
        }

        // 4. PAGINATION MANUAL
        $totalItems = count($all_tugas);
        $totalPages = ceil($totalItems / $perPage);
        $offset = ($page - 1) * $perPage;
        $tugas_tampil = array_slice($all_tugas, $offset, $perPage);

        $data = [
            'cv' => $cvData,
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

        return view('cv_view', $data);
    }
}

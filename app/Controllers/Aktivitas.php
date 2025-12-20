<?php

namespace App\Controllers;

use App\Models\AktivitasModel;

class Aktivitas extends BaseController
{
    public function create()
    {
        // Tampilkan Form Tambah Tugas
        return view('form_aktivitas');
    }

    public function store()
    {
        // 1. Validasi Input (Wajib isi nama & foto)
        if (!$this->validate([
            'nama_aktivitas' => 'required',
            'tanggal'        => 'required',
            'jam'            => 'required',
            'bukti_kegiatan' => [
                'rules' => 'uploaded[bukti_kegiatan]|is_image[bukti_kegiatan]|mime_in[bukti_kegiatan,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'Harus upload foto bukti kegiatan!',
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format harus JPG atau PNG.'
                ]
            ]
        ])) {
            return redirect()->back()->withInput()->with('error', 'Cek kembali inputan Anda (Foto wajib diisi).');
        }

        // 2. PROSES UPLOAD FILE
        $fileBukti = $this->request->getFile('bukti_kegiatan');
        $namaFile = 'default.jpg'; // Jaga-jaga

        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            // Generate nama random (biar gak bentrok)
            $namaFile = $fileBukti->getRandomName();
            // Pindah ke folder public/uploads
            $fileBukti->move('uploads', $namaFile);
        }

        // 3. Simpan ke Database
        $model = new AktivitasModel();
        $model->save([
            'nim'            => session()->get('nim'),
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'jam'            => $this->request->getPost('jam'),
            'keterangan'     => $this->request->getPost('keterangan'),

            // Simpan Link Lengkap biar gampang dipanggil di HTML
            'file_bukti'     => base_url('uploads/' . $namaFile)
        ]);

        return redirect()->to('/dashboard')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $model = new AktivitasModel();
        $model->delete($id);
        return redirect()->to('/dashboard')->with('success', 'Aktivitas dihapus!');
    }

    // --- FUNGSI EDIT (Tampilkan Form dengan Data Lama) ---
    public function edit($id)
    {
        $model = new AktivitasModel();
        $data['aktivitas'] = $model->find($id);

        // Kalau data gak ketemu, balikin ke dashboard
        if (!$data['aktivitas']) {
            return redirect()->to('/dashboard');
        }

        return view('form_aktivitas', $data);
    }

    // --- FUNGSI UPDATE (Simpan Perubahan) ---
    public function update($id)
    {
        $model = new AktivitasModel();
        $lama = $model->find($id);

        // Validasi simpel aja
        if (!$this->validate(['nama_aktivitas' => 'required'])) {
            return redirect()->back()->withInput();
        }

        // Siapkan data update
        $dataUpdate = [
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'jam'            => $this->request->getPost('jam'),
            'keterangan'     => $this->request->getPost('keterangan'),
        ];

        // Cek apakah user upload foto baru?
        $fileBukti = $this->request->getFile('bukti_kegiatan');
        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            // Upload foto baru
            $namaFile = $fileBukti->getRandomName();
            $fileBukti->move('uploads', $namaFile);
            $dataUpdate['file_bukti'] = base_url('uploads/' . $namaFile);

            // (Opsional) Hapus foto lama kalau mau hemat storage
            // if(!empty($lama['file_bukti'])) { ...unlink... } 
        }

        $model->update($id, $dataUpdate);

        return redirect()->to('/dashboard')->with('success', 'Aktivitas berhasil diupdate!');
    }
}

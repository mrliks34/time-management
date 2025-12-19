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
        // 1. Validasi Input
        if (!$this->validate([
            'nama_aktivitas' => 'required',
            'tanggal'        => 'required',
            'jam'            => 'required',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Semua data wajib diisi!');
        }

        // 2. Simpan ke Database
        $model = new AktivitasModel();
        $model->save([
            'nim'            => session()->get('nim'), // Link ke user yang login
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'jam'            => $this->request->getPost('jam'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'file_bukti'     => 'default.jpg' // Sementara default dulu
        ]);

        return redirect()->to('/dashboard')->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $model = new AktivitasModel();
        $model->delete($id);
        return redirect()->to('/dashboard')->with('success', 'Aktivitas dihapus!');
    }
}

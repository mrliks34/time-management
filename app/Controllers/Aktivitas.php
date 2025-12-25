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
        // 1. Validasi Simple Aja Dulu
        if (!$this->validate([
            'nama_aktivitas' => 'required',
            'tanggal'        => 'required',
            'jam'            => 'required',
            // 'bukti_kegiatan' => ... (KITA KOMENTARI DULU BIAR GAK REWEL)
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak lengkap!');
        }

        // 2. PROSES UPLOAD (Tetap Jalan)
        $fileBukti = $this->request->getFile('bukti_kegiatan');
        $namaFile = ''; // Default kosong

        // Cek kalau user upload foto
        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            $namaFile = $fileBukti->getRandomName();
            $fileBukti->move('uploads', $namaFile);
            $linkFile = base_url('uploads/' . $namaFile);
        } else {
            $linkFile = ''; // Kalau gak upload, kosongin aja
        }

        // 3. Simpan ke Database
        $model = new AktivitasModel();

        // KITA CEK DULU DATANYA (DEBUGGING)
        // dd([ ... ]); // Kalau mau ngecek data sebelum masuk, uncomment ini

        $model->save([
            'nim'            => session()->get('nim'),
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'jam'            => $this->request->getPost('jam'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'file_bukti'     => $linkFile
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

    public function toggle($id)
    {
        $model = new \App\Models\AktivitasModel();
        $task = $model->find($id);

        if ($task) {
            // Ubah Status (1 jadi 0, 0 jadi 1)
            $newStatus = ($task['is_done'] == 1) ? 0 : 1;
            $model->update($id, ['is_done' => $newStatus]);

            return $this->response->setJSON(['success' => true, 'new_status' => $newStatus]);
        }

        return $this->response->setJSON(['success' => false]);
    }

    // --- FITUR BARU: AUTO-SAVE CHECKLIST ---
    public function toggle_status($id)
    {
        // 1. Set Timezone Asia/Jakarta (Wajib biar jamnya bener)
        date_default_timezone_set('Asia/Jakarta');

        $model = new AktivitasModel();
        $tugas = $model->find($id);

        if (!$tugas) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tugas tidak ditemukan']);
        }

        // 2. Tentukan Status Baru & Waktu Selesai
        // Kalau sekarang 1 (Done), berarti mau di-undo jadi 0 (Not Done) -> Waktu hapus
        // Kalau sekarang 0, berarti mau jadi 1 -> Catat waktu SEKARANG
        $isNowDone = ($tugas['is_done'] == 1) ? 0 : 1;
        $waktuSelesai = ($isNowDone == 1) ? date('Y-m-d H:i:s') : null;

        // 3. Update Database
        $model->update($id, [
            'is_done' => $isNowDone,
            'finished_at' => $waktuSelesai
        ]);

        // 4. Siapkan Label Tanggal Cantik (Format: Kamis, 25 Des 14:00)
        $labelTanggal = "";
        if ($isNowDone && $waktuSelesai) {
            $time = strtotime($waktuSelesai);
            $hariIndo = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
            $hari = $hariIndo[date('l', $time)];
            $labelTanggal = "Selesai: " . $hari . ", " . date('d M H:i', $time);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'new_status' => $isNowDone,
            'finished_at_label' => $labelTanggal // Kirim label ini ke JS
        ]);
    }
}

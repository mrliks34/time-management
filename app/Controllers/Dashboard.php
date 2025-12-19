<?php

namespace App\Controllers;

use App\Models\ApiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // 1. Cek Login
        if (!session()->get('is_logged_in')) {
            return redirect()->to('/auth/login');
        }

        // 2. Ambil Token
        $token = session()->get('token_kampus');

        // 3. Tarik Data Tugas
        $apiModel = new ApiModel();
        $raw_tugas = $apiModel->getTugas($token);

        // 4. Data Dummy CV (INI YANG BIKIN ERROR TADI KARENA DISINGKAT)
        $data_cv = [
            'nama' => session()->get('nim'), // Pake NIM dulu buat nama sementara
            'nim'  => session()->get('nim'),
            'role' => 'Mahasiswa',
            'desc' => 'Mahasiswa rajin yang sedang mengerjakan tugas akhir CI4.',
            'foto' => 'https://ui-avatars.com/api/?name=' . session()->get('nim') // Foto dummy pake inisial
        ];

        // 5. Kirim ke View
        $data = [
            'tugas' => $raw_tugas,
            'cv'    => $data_cv
        ];

        return view('dashboard_view', $data);
    }
}

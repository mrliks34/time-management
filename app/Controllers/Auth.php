<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\UserModel; // Nanti buat simpen user lokal kalo perlu

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('login_view');
    }

    public function process_login()
    {
        $nim = $this->request->getPost('nim');
        $password = $this->request->getPost('password');

        $apiModel = new \App\Models\ApiModel();
        $cvModel  = new \App\Models\CvModel();

        // 1. Minta Token ke Kampus
        $result = $apiModel->login($nim, $password);

        // Pastikan key tokennya benar (sesuai API abang: 'access_token' atau 'token')
        // Di sini saya handle dua kemungkinan biar aman
        $token = $result['access_token'] ?? $result['token'] ?? null;

        if ($token) {

            // --- LOGIKA SYNC DATA CANGGIH (UPDATE OTOMATIS) ---

            // 2. Ambil Biodata Lengkap dari API (Pake Token tadi)
            $profilApi = $apiModel->getBiodata($token);

            // Siapkan data untuk disimpan (Mapping dari JSON API Abang ke Database Lokal)
            $saveData = [
                'nim'       => $nim,
                // Pakai Null Coalescing (??) biar gak error kalau datanya kosong
                'nama'      => $profilApi['nama'] ?? $nim,
                'email'     => $profilApi['email'] ?? '',
                'no_hp'     => $profilApi['hp'] ?? '',
                'alamat'    => $profilApi['alamat'] ?? '',
                // Ambil URL Foto yang panjang itu
                'foto'      => $profilApi['fotoContentUrl'] ?? 'https://ui-avatars.com/api/?name=' . urlencode($nim),
                // Bikin deskripsi otomatis keren
                'deskripsi' => isset($profilApi['prodi'])
                    ? "Mahasiswa Prodi " . $profilApi['prodi'] . " di " . ($profilApi['perguruanTinggi'] ?? 'UYM')
                    : 'Mahasiswa Universitas Yatsi Madani'
            ];

            // 3. Cek User di Database Lokal
            $cekUser = $cvModel->where('nim', $nim)->first();

            if ($cekUser) {
                // Kalo user UDAH ADA -> UPDATE datanya (biar foto/alamat selalu baru)
                $cvModel->update($cekUser['id'], $saveData);
            } else {
                // Kalo user BELUM ADA -> INSERT baru
                $cvModel->save($saveData);
            }
            // ----------------------------------------------------

            // 4. Simpan Sesi
            session()->set([
                'is_logged_in' => true,
                'nim'          => $nim,
                'nama'         => $saveData['nama'], // Simpan nama di sesi biar gampang dipanggil
                'foto'         => $saveData['foto'], // Simpan foto di sesi biar loading gambar cepet
                'token_kampus' => $token
            ]);

            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Login Gagal. Cek NIM/Password.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}

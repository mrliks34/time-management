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
        $cvModel  = new \App\Models\CvModel(); // Panggil Model Database

        // 1. Minta Token ke Kampus
        $result = $apiModel->login($nim, $password);

        if (isset($result['access_token'])) {
            $token = $result['access_token'];

            // --- LOGIKA SYNC DATA KAMPUS ---

            // A. Cek apakah user ini sudah ada di Database Lokal?
            $cekUser = $cvModel->where('nim', $nim)->first();

            if (!$cekUser) {
                // B. Kalo BELUM ADA, kita ambil data dari Token Kampus
                // Token JWT itu isinya ada data user, kita decode aja (gak perlu API call lagi)
                $tokenParts = explode('.', $token);
                $payload = json_decode(base64_decode($tokenParts[1]), true);

                // Ambil Nama dari token (biasanya key-nya 'name' atau 'sub')
                $namaAsli = $payload['name'] ?? $payload['username'] ?? $nim;

                // C. Simpan ke Database Lokal (Initial Data)
                $cvModel->save([
                    'nim'       => $nim,
                    'nama'      => $namaAsli,
                    'role'      => 'Mahasiswa',
                    'deskripsi' => 'Mahasiswa Universitas Yatsi Madani', // Default desc
                    'foto'      => 'https://ui-avatars.com/api/?name=' . urlencode($namaAsli)
                ]);
            }
            // -------------------------------

            // Simpan sesi
            session()->set([
                'is_logged_in' => true,
                'nim'          => $nim,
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
        return redirect()->to('/auth/login');
    }
}

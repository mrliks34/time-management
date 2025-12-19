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

        // 1. Minta Token ke Kampus
        $result = $apiModel->login($nim, $password);

        if (isset($result['access_token'])) {
            // LOGIN SUKSES! 
            // Simpan Token Sakti ke Session biar bisa dipake di Dashboard
            session()->set([
                'is_logged_in' => true,
                'nim'          => $nim,
                'token_kampus' => $result['access_token'] // <--- INI HARTA KARUNNYA
            ]);

            return redirect()->to('/dashboard');
        } else {
            // LOGIN GAGAL
            return redirect()->back()->with('error', 'NIM atau Password Salah (Atau Server Kampus Down)');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}

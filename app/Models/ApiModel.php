<?php

namespace App\Models;

use CodeIgniter\Model;

class ApiModel
{
    // Kita pakai URL dasar yang baru ditemuin (v2/lms)
    protected $baseUrl = 'https://mahasiswa.lms.uym.ac.id/v2/lms';

    // Fungsi Ambil Tugas (Versi Postman Native PHP)
    public function getTugas($token)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            // Perhatikan URL-nya sudah pakai /v2/lms/tugas
            CURLOPT_URL => 'https://mahasiswa.lms.uym.ac.id/v2/lms/tugas?periode=20251&page=1&per_page=20&search=',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',

            // Masukin Token Variable ke Header
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer ' . $token
            ),

            // OBAT ANTI ERROR SSL XAMPP (Wajib ditambahin)
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        // Ambil info status http (200/401/500)
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        if ($err) {
            // Kalau koneksi putus
            return [];
        } else {
            // Kalau sukses konek
            if ($httpcode == 200) {
                // Ubah JSON teks jadi Array PHP
                $body = json_decode($response, true);

                // Ambil bungkus 'data'-nya
                return $body['data'] ?? [];
            }
        }

        return [];
    }

    // Fungsi Login buat minta Token (Gaya Native CURL)
    public function login($nim, $password)
    {
        $curl = curl_init();

        // Data yang diminta server kampus (sesuai bocoran Postman lu)
        $postData = [
            "client_id"   => "web",
            "grant_type"  => "password",
            "password"    => $password,
            "username"    => $nim,
            "target_role" => "ROLE_MAHASISWA",
            "college_id"  => "041105" // ID Kampus lu (Jangan diubah)
        ];

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://mahasiswa.lms.uym.ac.id/access_token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json'
            ),
            // Obat Anti Error SSL XAMPP
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Kalau Login Sukses (Kode 200)
        if ($httpcode == 200) {
            return json_decode($response, true);
        }

        return null; // Gagal login
    }
}

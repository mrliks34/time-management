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

    public function login($nim, $password)
    {
        $curl = curl_init();

        // 1. Cookie Browser (PENTING: Pake kutip SATU '...' biar simbol $ aman)
        $cookie = '_ga_2JGVLTYM4B=GS2.1.s1761224936$o5$g1$t1761224960$j36$l0$h0; _ga=GA1.1.1812101842.1761138631; auth.strategy=local; auth._token.local=false; auth._token_expiration.local=false; auth._refresh_token.local=false; auth._refresh_token_expiration.local=false';

        $postData = [
            "client_id"   => "web",
            "grant_type"  => "password",
            "password"    => $password,
            "username"    => $nim,
            "target_role" => "ROLE_MAHASISWA",
            "college_id"  => "041105",
            "scope"       => ["*:*"]
        ];

        curl_setopt_array($curl, array(
            // KOREKSI 1: URL Login ternyata gak pake /lms/ (Sesuai Raw Header)
            CURLOPT_URL => 'https://mahasiswa.lms.uym.ac.id/v2/access_token',

            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($postData),

            // KOREKSI 2: Header harus MIRIP PERSIS sama Firefox
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'college-id: 041105', // <--- INI DIA YANG BENAR (Pake Strip)
                'Origin: https://mahasiswa.lms.uym.ac.id', // Pura-pura dari web resmi
                'Referer: https://mahasiswa.lms.uym.ac.id/', // Pura-pura dari web resmi
                'User-Agent: Mozilla/5.0 (X11; Linux x86_64; rv:144.0) Gecko/20100101 Firefox/144.0',
                'Cookie: ' . $cookie
            ),

            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
        ));

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        // Debugging
        if ($httpcode != 200) {
            echo "Login Gagal! Status: " . $httpcode . "<br>";
            echo "Pesan: ";
            var_dump($response);
            die();
        }

        return json_decode($response, true);
    }
    // ... fungsi login & getTugas yang lama ...

    // TAMBAHKAN FUNGSI INI
    public function getBiodata($token)
    {
        $client = \Config\Services::curlrequest();
        $headers = [
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json',
        ];

        try {
            // GANTI URL INI DENGAN URL YANG MENGHASILKAN JSON PROFIL TADI
            // Contoh: 'https://api.uym.ac.id/v1/mahasiswa' atau sesuai dokumentasi kampus
            $response = $client->get('https://mahasiswa.lms.uym.ac.id/v1/mahasiswa/23050904/biodata_singkat_web', [
                'headers' => $headers,
                'http_errors' => false
            ]);

            $json = json_decode($response->getBody(), true);

            // Cek apakah data valid (biasanya ada key 'idMahasiswa' atau 'nama')
            if (isset($json['idMahasiswa'])) {
                return $json;
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}

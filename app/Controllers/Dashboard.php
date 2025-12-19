<?php

namespace App\Controllers;

use App\Models\ApiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // --- SEMENTARA MASIH HARDCODE TOKEN (Gpp, nanti kita automasi loginnya) ---
        // Pastikan token ini masih aktif (kalau error, ambil baru lagi di inspect element)
        $token = "eyJhbGciOiJSUzI1NiIsInR5cCI6IkpXVCJ9.eyJhc19uYW1lIjoiIiwiYXNfcHJvZGkiOm51bGwsImFzX3JvbGUiOiIiLCJhc19yb2xlX29wZW5hcGkiOiIiLCJhc191c2VybmFtZSI6IiIsImFzX3VzZXJuYW1lX29wZW5hcGkiOiIiLCJhc191dWlkIjoiIiwiYXVkIjoid2ViIiwiY29sbGVnZV9pZCI6IjA0MTEwNSIsImV4cCI6MTc2NjEzMTU2OSwiaWF0IjoxNzY2MDY2NzY5LCJqdGkiOiI4NnI0a3Z3eXVjaGkxdXFhNXd4Mml3cmJnc2d4eGRjZ3N4aXNib3JwYW12aXdsZ2NzYjJ1Z3NoMW5kd3Zqd3N5anc5aWo3cGY4M3pvNXYxNyIsIm5hbWUiOiJBQkRVTCBNQUxJSyBISURBWUFUVUxMQUgiLCJuYmYiOjE3NjYwNjY3NjksInByb2RpIjpbXSwicm9sZSI6IlJPTEVfTUFIQVNJU1dBIiwicm9sZV9vcGVuYXBpIjoiIiwic2NvcGVzIjpbIkY1OkIiLCJGNjpCIl0sInN0YXRlIjoiIiwic3ViIjoiMi0yMzA1MDkwNCIsInVzZXJuYW1lIjoiMjMwNTA5MDQiLCJ1c2VybmFtZV9vcGVuYXBpIjoiIiwidXVpZCI6Ijc2OWFlMmYzLWRjYTQtNTAxYi05MzE1LTc0NjA1OTM1ZmYzZCJ9.EU4gGlZOaPB-aImdqvSngrH1ZhdCt9lkvKfE6klwY2DgkqIPJjTf3JXQEYwySpmYt3xINU8dntZ8fDaS3F8vKuwAyQSK9S9yZXruDUNZTfJ-1dB_rhCX6PTLbD7WmvSnydmlwTdEBqwyOL-4Tz7wwnH-WQRJZms84V8JcIQoVuJy6jRCXd-AlWTk9SyjPRbfARD3pcE0epSXVtg3sWNV56sqKfAmVeVzMVOsOzKO5fUdwuVF2YXT9NcRoE3SlqkfECBcNXdVjlSuYQl0PdWbSm-qtkYBKCXR8xCVeAY0aSmWe3whc9PRWjcwMi-ycoy2a_IzUT9guy4l1LLe3P1aAw";

        $apiModel = new ApiModel();
        $raw_tugas = $apiModel->getTugas($token);

        // --- DATA DUMMY BUAT FITUR CV (Nanti kita ambil dari Database) ---
        $data_cv = [
            'nama' => 'Abdul Malik Hidayatullah',
            'nim'  => '23050904',
            'role' => 'Mahasiswa / Fullstack Developer',
            'desc' => 'Saya adalah mahasiswa yang gemar coding CI4 dan sedang membangun startup kampus.',
            'foto' => 'https://via.placeholder.com/150' // Nanti ganti path foto asli
        ];

        // Packing data buat dikirim ke View
        $data = [
            'tugas' => $raw_tugas,
            'cv'    => $data_cv
        ];

        // Hapus dd(), ganti jadi return view
        return view('dashboard_view', $data);
    }
}

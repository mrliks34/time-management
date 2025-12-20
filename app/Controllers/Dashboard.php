<?php

namespace App\Controllers;

use App\Models\ApiModel;
use App\Models\CvModel;
use App\Models\AktivitasModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $apiModel = new ApiModel();
        $cvModel  = new CvModel();
        $aktivitasModel = new AktivitasModel();
        $request = \Config\Services::request();

        // 1. KAMUS MATKUL BACKUP (Jaga-jaga kalau JSON error)
        $kamus_matkul = [
            'IKM501' => 'Pemrograman SQL',
            'IKM502' => 'Inovasi Produk Perangkat Lunak',
            'IKM503' => 'Desain UI/UX',
            'IKM504' => 'Pemrograman Web',
            'IKM506' => 'Internet of Things',
        ];

        // 2. AMBIL DATA
        if (session()->get('is_logged_in')) {
            $nimTarget = session()->get('nim');
            $token = session()->get('token_kampus');
            $raw_tugas = $apiModel->getTugas($token);
            $manual_tugas = $aktivitasModel->where('nim', $nimTarget)->findAll();
        } else {
            $nimTarget = '23050904';
            $raw_tugas = [];
            $manual_tugas = [];
        }

        // 3. PROSES DATA (FILTER & MAPPING)
        $final_tugas = [];
        $sekarang = time();

        if (!empty($raw_tugas)) {
            foreach ($raw_tugas as $t) {

                // A. LOGIKA AUTO-CHECKLIST (Dari JSON Kamu)
                // Kalau jumlah_pengumpulan > 0, berarti sudah submit
                $sudah_kumpul = isset($t['jumlah_pengumpulan']) && $t['jumlah_pengumpulan'] > 0;
                $sudah_dinilai = isset($t['jumlah_dinilai']) && $t['jumlah_dinilai'] > 0;
                $is_done = $sudah_kumpul || $sudah_dinilai;

                // B. FILTER BASI (Hanya Tampil yang Belum Lewat Deadline)
                if (isset($t['waktu_selesai'])) {
                    $deadline = strtotime($t['waktu_selesai']);
                    // Kalau deadline lewat TAPI belum dikerjain -> HILANGKAN
                    // Kalau deadline lewat TAPI sudah dikerjain -> HILANGKAN JUGA (Biar bersih)
                    // Jadi intinya: Tampilkan cuma yang MASA DEPAN.
                    if ($deadline < $sekarang) {
                        continue;
                    }
                }

                // C. AMBIL NAMA MATKUL (Jalur JSON Raw Kamu)
                // Jalur Utama: t -> kelas_kuliah -> mata_kuliah -> nama
                $nama_api = $t['kelas_kuliah']['mata_kuliah']['nama']
                    ?? $t['mata_kuliah']['nama'] // Jalur alternatif
                    ?? null;

                $kode = $t['kelas_kuliah']['mata_kuliah']['kode']
                    ?? $t['id_mata_kuliah']
                    ?? 'UMUM';

                // Prioritas: API -> Kamus -> Kode
                $nama_matkul_final = $nama_api ?? $kamus_matkul[$kode] ?? $kode;

                $final_tugas[] = [
                    'jenis'   => 'API',
                    'judul'   => $t['judul'],
                    'matkul'  => $nama_matkul_final, // <-- INI PASTI BENAR SEKARANG
                    'waktu'   => $t['waktu_selesai'] ?? date('Y-m-d H:i:s', strtotime('+7 days')),
                    'id'      => $t['id'],
                    'is_done' => $is_done // Status Checklist Otomatis
                ];
            }
        }


        // B. Proses Tugas Manual
        if (!empty($manual_tugas)) {
            foreach ($manual_tugas as $m) {
                // Gabung Tanggal & Jam
                $waktu_manual = $m['tanggal'] . ' ' . $m['jam'];

                // Filter: Kalau tanggalnya sudah lewat, jangan ditampilin (Skip)
                if (strtotime($waktu_manual) < $sekarang) {
                    continue;
                }

                $final_tugas[] = [
                    'jenis'      => 'MANUAL',
                    'judul'      => $m['nama_aktivitas'],
                    'matkul'     => 'Kegiatan Pribadi',
                    'waktu'      => $waktu_manual,
                    'id'         => $m['id'],
                    'file_bukti' => $m['file_bukti'], // <--- Pastikan ini ada
                    'is_done'    => false
                ];
            }
        }

        // 4. SORTING (Deadline Terdekat di Atas)
        usort($final_tugas, function ($a, $b) {
            return strtotime($a['waktu']) - strtotime($b['waktu']);
        });

        // 5. PAGINATION (Limit 5 per Halaman)
        $page = $request->getVar('page') ? (int)$request->getVar('page') : 1;
        $perPage = 10; // Batas 5 tugas
        $total = count($final_tugas);
        $offset = ($page - 1) * $perPage;

        // Potong Data
        $tugas_tampil = array_slice($final_tugas, $offset, $perPage);

        $pager_info = [
            'current_page' => $page,
            'total_pages'  => ceil($total / $perPage),
            'has_next'     => ($offset + $perPage) < $total,
            'has_prev'     => $page > 1
        ];

        // 6. Data Pelengkap
        $data_cv = $cvModel->where('nim', $nimTarget)->first();

        // Hitung tugas selesai buat Chart
        $total_mingguan = 0;
        $selesai_mingguan = 0;
        foreach ($final_tugas as $ft) {
            if ((strtotime($ft['waktu']) - $sekarang) < 604800) {
                $total_mingguan++;
                if ($ft['is_done']) $selesai_mingguan++;
            }
        }
        $persen = ($total_mingguan > 0) ? round(($selesai_mingguan / $total_mingguan) * 100) : 0;

        $data = [
            'tugas' => $tugas_tampil,
            'pager' => $pager_info,
            'cv'    => $data_cv ?? ['nama' => 'Mahasiswa', 'nim' => $nimTarget, 'foto' => null],
            'stats' => ['persen' => $persen]
        ];

        return view('dashboard_view', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\CvModel;
use App\Models\PendidikanModel;
use App\Models\AktivitasModel;

class Home extends BaseController
{
    public function index()
    {
        // 1. CEK: APAKAH SUDAH LOGIN?
        if (session()->get('is_logged_in')) {
            // Kalau sudah login, langsung lempar ke Dashboard
            return redirect()->to('/dashboard');
        }

        // 2. KALAU BELUM LOGIN (TAMU)
        // Tampilkan CV Kamu (Abdul Malik) sebagai halaman depan

        $nimOwner = '23050904'; // <--- GANTI DENGAN NIM KAMU SENDIRI

        $cvModel = new CvModel();
        $pendidikanModel = new PendidikanModel();
        $aktivitasModel = new AktivitasModel();

        // Ambil data kamu buat ditampilin ke publik
        $data = [
            'cv' => $cvModel->where('nim', $nimOwner)->first(),
            'pendidikan' => $pendidikanModel->where('nim', $nimOwner)->orderBy('tahun_lulus', 'DESC')->findAll(),
            'aktivitas' => $aktivitasModel->where('nim', $nimOwner)->orderBy('tanggal', 'DESC')->findAll()
        ];

        // Tampilkan view CV yang udah ganteng tadi
        return view('cv_view', $data);
    }
}

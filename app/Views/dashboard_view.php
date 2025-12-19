<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Tugas Akhir</title>

    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .card-profile {
            border-top: 4px solid #0d6efd;
        }

        /* Efek Hover di Card Tugas */
        .tugas-item {
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            border: none;
        }

        .tugas-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .deadline-box {
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .text-matkul {
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 500;
        }

        .avatar-box {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-graduation-cap me-2"></i>Portal Mahasiswa
            </a>
            <span class="navbar-text text-white small">
                <?= date('d M Y') ?>
            </span>
        </div>
    </nav>

    <div class="container">
        <div class="row">

            <div class="col-lg-4 mb-4">
                <div class="card card-profile shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <img src="<?= $cv['foto'] ?>" class="rounded-circle mb-3 border border-3 border-light shadow-sm avatar-box">

                        <h5 class="fw-bold mb-1"><?= $cv['nama'] ?></h5>
                        <p class="text-muted small mb-2"><?= $cv['nim'] ?></p>
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-3"><?= $cv['role'] ?></span>

                        <div class="text-start bg-light p-3 rounded mb-3">
                            <small class="text-muted d-block fw-bold mb-1">Tentang Saya:</small>
                            <p class="small mb-0 text-secondary"><?= $cv['desc'] ?></p>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i> Edit CV</button>
                            <button class="btn btn-outline-danger btn-sm">Logout</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-tasks me-2 text-primary"></i>Daftar Tugas Aktif</h5>
                    <span class="badge bg-secondary"><?= count($tugas) ?> Tugas</span>
                </div>

                <?php if (empty($tugas)): ?>
                    <div class="alert alert-warning border-0 shadow-sm">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Tidak ada tugas yang ditemukan atau Token Expired.
                    </div>
                <?php else: ?>

                    <div class="row">
                        <?php foreach ($tugas as $t): ?>
                            <?php
                            // 1. Ambil Data (Pake null coalescing '??' biar gak error kalo kosong)
                            $judul = $t['judul'] ?? 'Tanpa Judul';
                            $deskripsi = $t['deskripsi'] ?? '';
                            $matkul = $t['pertemuan']['id_mata_kuliah'] ?? 'Umum';
                            $waktu_selesai = $t['waktu_selesai'] ?? null;

                            // 2. Format Tanggal
                            $deadline_tampil = '-';
                            $bg_deadline = 'bg-secondary';

                            if ($waktu_selesai) {
                                $timestamp = strtotime($waktu_selesai);
                                $deadline_tampil = date('d M Y, H:i', $timestamp);

                                // Cek apakah sudah telat?
                                if ($timestamp < time()) {
                                    $bg_deadline = 'bg-danger'; // Merah kalo telat
                                } else {
                                    $bg_deadline = 'bg-success'; // Hijau kalo aman
                                }
                            }
                            ?>

                            <div class="col-12 mb-3">
                                <div class="card tugas-item shadow-sm border-start border-4 border-primary">
                                    <div class="card-body py-3">
                                        <div class="row align-items-center">
                                            <div class="col-md-8">
                                                <small class="text-matkul text-uppercase">
                                                    <i class="fas fa-book-open me-1"></i> <?= $matkul ?>
                                                </small>
                                                <h6 class="mb-1 mt-1 fw-bold text-dark"><?= $judul ?></h6>
                                                <p class="small text-muted mb-0 text-truncate" style="max-width: 90%;">
                                                    <?= $deskripsi ? substr($deskripsi, 0, 80) . '...' : 'Tidak ada deskripsi' ?>
                                                </p>
                                            </div>

                                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                                <div class="d-inline-block text-end">
                                                    <small class="text-muted d-block" style="font-size: 10px;">Batas Waktu</small>
                                                    <span class="badge <?= $bg_deadline ?> deadline-box">
                                                        <?= $deadline_tampil ?>
                                                    </span>
                                                </div>
                                                <div class="mt-2">
                                                    <a href="#" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 12px;">Detail</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>
            </div>

        </div>
    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - <?= $cv['nama'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #e9ecef;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px 0;
        }

        .a4-paper {
            background: white;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 50px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }

        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #f8f9fa;
        }

        .section-title {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #0d6efd;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .timeline-item {
            border-left: 2px solid #e9ecef;
            padding-left: 20px;
            padding-bottom: 20px;
            position: relative;
        }

        .timeline-item::before {
            content: '';
            width: 12px;
            height: 12px;
            background: #0d6efd;
            position: absolute;
            left: -7px;
            top: 5px;
            border-radius: 50%;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .a4-paper {
                box-shadow: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="d-flex justify-content-center gap-2 mb-4 no-print">
            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary rounded-pill"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
            <button onclick="window.print()" class="btn btn-primary rounded-pill"><i class="fas fa-print"></i> Cetak PDF</button>
        </div>

        <div class="a4-paper">

            <div class="row align-items-center mb-5">
                <div class="col-md-8">
                    <h1 class="fw-bold text-dark"><?= $cv['nama'] ?></h1>
                    <h5 class="text-muted mb-3">Mahasiswa Universitas Yatsi Madani</h5>
                    <p class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i> <?= $cv['email'] ?></p>
                    <p class="mb-1"><i class="fas fa-phone me-2 text-primary"></i> <?= $cv['no_hp'] ?></p>
                    <p class="mb-0"><i class="fas fa-map-marker-alt me-2 text-primary"></i> <?= $cv['alamat'] ?></p>
                </div>
                <div class="col-md-4 text-center">
                    <img src="<?= $cv['foto'] ?? 'https://ui-avatars.com/api/?name=' . $cv['nama'] ?>" class="profile-img shadow-sm">
                </div>
            </div>

            <h5 class="section-title fw-bold"><i class="fas fa-user me-2"></i> Tentang Saya</h5>
            <p class="text-secondary mb-5" style="line-height: 1.8;">
                <?= $cv['deskripsi'] ?? 'Seorang mahasiswa yang berdedikasi tinggi.' ?>
            </p>

            <h5 class="section-title fw-bold"><i class="fas fa-graduation-cap me-2"></i> Riwayat Pendidikan</h5>
            <div class="ms-2">
                <?php if (empty($pendidikan)): ?>
                    <p class="text-muted">Data pendidikan belum ditambahkan.</p>
                <?php else: ?>
                    <?php foreach ($pendidikan as $p): ?>
                        <div class="timeline-item">
                            <h5 class="fw-bold mb-1"><?= $p['nama_sekolah'] ?></h5>
                            <div class="text-primary fw-bold small mb-1">
                                <?= $p['jenjang'] ?> <?= $p['jurusan'] ? ' - ' . $p['jurusan'] : '' ?>
                            </div>
                            <span class="badge bg-light text-dark border">
                                <i class="far fa-calendar-alt me-1"></i> <?= $p['tahun_masuk'] ?> - <?= $p['tahun_lulus'] ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <h5 class="section-title fw-bold mt-4"><i class="fas fa-tasks me-2"></i> Aktivitas Terbaru</h5>
            <p class="text-muted small">Daftar kegiatan dan tugas yang sedang dikerjakan:</p>
            <ul class="list-group list-group-flush">
                <li class="list-group-item ps-0 border-0"><i class="fas fa-check-circle text-success me-2"></i> Mengembangkan Aplikasi Time Management (Proyek Akhir)</li>
            </ul>

        </div>
    </div>

</body>

</html>